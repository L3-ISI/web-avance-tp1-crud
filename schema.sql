-- Table des étudiants (cours M1 partie 1, slide 15)
-- À exécuter une seule fois dans la base smart_university.
CREATE TABLE etudiants (
    id        SERIAL PRIMARY KEY,
    matricule VARCHAR(20)  UNIQUE NOT NULL,
    nom       VARCHAR(100) NOT NULL,
    prenom    VARCHAR(100) NOT NULL,
    email     VARCHAR(150) UNIQUE NOT NULL,
    niveau    VARCHAR(2)   NOT NULL -- L1, L2, L3
);
