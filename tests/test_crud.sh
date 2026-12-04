#!/usr/bin/env bash
# Test de bout en bout du CRUD : lance le serveur PHP intégré,
# envoie les formulaires avec curl et vérifie le résultat en base.
#
# Prérequis : PostgreSQL démarré (conteneur dev-postgres), table créée, .env rempli.
# Lancement (depuis n'importe où) : bash tests/test_crud.sh
#
# Le test crée des étudiants (matricules T001 à T004) puis les supprime.
# Il refuse de tourner si la table n'est pas vide, pour ne jamais toucher à de vraies données.

cd "$(dirname "$0")/.." || exit 1          # dossier du TP

# Nom de la base et utilisateur lus dans .env (le mot de passe n'est pas utilisé :
# psql tourne dans le conteneur, en connexion locale)
lire_env() { grep -E "^$1=" .env | cut -d= -f2-; }
DB_NAME=$(lire_env DB_NAME)
DB_USER=$(lire_env DB_USER)

PORT=8765
U=http://127.0.0.1:$PORT
TMP=$(mktemp -d)                            # page.html et journal du serveur

sql() { docker exec dev-postgres psql -U "$DB_USER" -d "$DB_NAME" -Atc "$1"; }

n=$(sql 'SELECT count(*) FROM etudiants') || { echo "Base inaccessible : PostgreSQL est-il démarré ?"; exit 1; }
if [ "$n" != 0 ]; then
  echo "La table etudiants contient $n ligne(s) : test annulé pour ne pas toucher à tes données."
  exit 1
fi

php -S 127.0.0.1:$PORT >"$TMP/server.log" 2>&1 &
SRV=$!
trap 'kill $SRV; rm -rf "$TMP"' EXIT        # à la fin : arrêt du serveur, ménage
sleep 1

ok=0; ko=0
check() { # description, condition (0 = vrai)
  if [ "$2" -eq 0 ]; then echo "  ✅ $1"; ok=$((ok+1)); else echo "  ❌ $1"; ko=$((ko+1)); fi
}
code() { curl -s -o /dev/null -w '%{http_code}' "$@"; }
post() { curl -s -o "$TMP/page.html" -w '%{http_code}' -X POST "$@"; }
page() { cat "$TMP/page.html"; }

echo "R — liste vide"
check "index.php répond 200" $([ "$(code $U/index.php)" = 200 ]; echo $?)

echo "C — création"
c=$(post $U/create.php --data-urlencode matricule=" T001 " -d nom=Diop -d prenom=Awa -d email=awa@test.sn -d niveau=L3)
check "création valide -> redirection 302" $([ "$c" = 302 ]; echo $?)
check "matricule enregistré sans espaces (trim)" $([ "$(sql "SELECT count(*) FROM etudiants WHERE matricule='T001'")" = 1 ]; echo $?)
post $U/create.php -d matricule=T002 -d nom=Fall -d prenom=Moussa -d email=moussa@test.sn -d niveau=L2 >/dev/null
A=$(sql "SELECT id FROM etudiants WHERE matricule='T001'")
B=$(sql "SELECT id FROM etudiants WHERE matricule='T002'")
check "deux étudiants en base" $([ "$(sql 'SELECT count(*) FROM etudiants')" = 2 ]; echo $?)
check "la liste affiche Diop et Fall" $(curl -s $U/index.php | grep -q Diop && curl -s $U/index.php | grep -q Fall; echo $?)

echo "Validation — création invalide"
c=$(post $U/create.php -d matricule= -d nom=Ndiaye -d prenom= -d email=pasunemail -d niveau=M1)
check "pas de redirection (200)" $([ "$c" = 200 ]; echo $?)
check "message matricule obligatoire" $(page | grep -q "matricule est obligatoire"; echo $?)
check "message email invalide" $(page | grep -q "email n&#039;est pas valide"; echo $?)
check "message niveau invalide" $(page | grep -q "L1, L2 ou L3"; echo $?)
check "valeur saisie réaffichée (Ndiaye)" $(page | grep -q 'value="Ndiaye"'; echo $?)
check "rien d'enregistré" $([ "$(sql 'SELECT count(*) FROM etudiants')" = 2 ]; echo $?)

echo "Validation — doublons à la création"
post $U/create.php -d matricule=T003 -d nom=X -d prenom=Y -d email=awa@test.sn -d niveau=L1 >/dev/null
check "email déjà utilisé" $(page | grep -q "Cet email est déjà utilisé"; echo $?)
post $U/create.php -d matricule=T001 -d nom=X -d prenom=Y -d email=autre@test.sn -d niveau=L1 >/dev/null
check "matricule déjà utilisé" $(page | grep -q "Ce matricule est déjà utilisé"; echo $?)

echo "XSS — affichage échappé"
post $U/create.php -d matricule=T004 --data-urlencode 'nom=<script>alert(1)</script>' -d prenom=Z -d email=xss@test.sn -d niveau=L1 >/dev/null
check "la liste affiche &lt;script&gt; et pas <script>" $(curl -s $U/index.php | grep -q '&lt;script&gt;' && ! curl -s $U/index.php | grep -q '<script>alert'; echo $?)

echo "U — modification"
check "edit.php pré-remplit les valeurs" $(curl -s "$U/edit.php?id=$A" | grep -q 'value="Diop"' && curl -s "$U/edit.php?id=$A" | grep -q 'value="L3" selected'; echo $?)
c=$(post "$U/edit.php?id=$A" -d matricule=T001 -d nom=Diop -d prenom=Aïssatou -d email=awa@test.sn -d niveau=L2)
check "modification valide -> 302" $([ "$c" = 302 ]; echo $?)
check "prénom et niveau modifiés en base" $([ "$(sql "SELECT prenom||'/'||niveau FROM etudiants WHERE id=$A")" = "Aïssatou/L2" ]; echo $?)
post "$U/edit.php?id=$A" -d matricule=T001 -d nom=Diop -d prenom=A -d email=moussa@test.sn -d niveau=L2 >/dev/null
check "email d'un autre étudiant refusé" $(page | grep -q "Cet email est déjà utilisé"; echo $?)
post "$U/edit.php?id=$A" -d matricule=T001 -d nom= -d prenom=A -d email=awa@test.sn -d niveau=L2 >/dev/null
check "nom vide refusé" $(page | grep -q "nom est obligatoire"; echo $?)
check "id inexistant -> 404 (GET)" $([ "$(code "$U/edit.php?id=999999")" = 404 ]; echo $?)
check "id inexistant -> 404 (POST)" $([ "$(post "$U/edit.php?id=999999" -d nom=x)" = 404 ]; echo $?)

echo "D — suppression"
check "delete.php en GET -> 405" $([ "$(code "$U/delete.php?id=$A")" = 405 ]; echo $?)
check "rien supprimé par le GET" $([ "$(sql "SELECT count(*) FROM etudiants WHERE id=$A")" = 1 ]; echo $?)
check "la liste contient les boutons Supprimer" $(curl -s $U/index.php | grep -q 'action="delete.php"'; echo $?)
for id in $(sql "SELECT id FROM etudiants WHERE matricule IN ('T001','T002','T004')"); do
  c=$(post $U/delete.php -d id=$id)
  check "suppression id $id -> 302" $([ "$c" = 302 ]; echo $?)
done
check "table vide à la fin" $([ "$(sql 'SELECT count(*) FROM etudiants')" = 0 ]; echo $?)

echo "Partiel _form.php"
check "_form.php ouvert directement -> 404" $([ "$(code $U/_form.php)" = 404 ]; echo $?)
echo "Erreurs PHP dans le journal du serveur :"
grep -iE 'warning|notice|fatal|deprecated' "$TMP/server.log" || echo "  aucune"
echo "Résultat : $ok réussis, $ko échoués"
[ "$ko" -eq 0 ]                             # code de sortie : 0 si tout passe
