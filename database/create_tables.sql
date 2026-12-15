CREATE DATABASE livraison;

CREATE TABLE moto (
	id INT PRIMARY KEY,
	marque VARCHAR(100),
	matricule INT
);

CREATE TABLE livreur (
	id INT PRIMARY KEY,
	nom VARCHAR(100),
	prenom VARCHAR(100),
    telephone INT
);

CREATE TABLE depot(
    id INT PRIMARY KEY,
    nom_depot VARCHAR(100),
    adresse VARCHAR(100)
);

CREATE TABLE zone (
    id INT PRIMARY KEY,
    nom_zone VARCHAR(100)
);

CREATE TABLE distance(
    id_zone INT PRIMARY KEY,
    id_depot INT PRIMARY KEY,
    distance_km INT,
    FOREIGN KEY (id_zone) REFERENCES zone(id),
    FOREIGN KEY (id_depot) REFERENCES depot(id)
);

CREATE TABLE tourner(
    id INT PRIMARY KEY,
    date_debut DATETIME,
    date_fin DATETIME,
    recette INT,
    carburant DECIMAL,
    id_moto INT,
    id_livreur INT,
    id_depot INT,
    id_zone INT,
    FOREIGN KEY (id_moto) REFERENCES moto(id),
    FOREIGN KEY (id_livreur) REFERENCES livreur(id),
    FOREIGN KEY (id_zone) REFERENCES zone(id),
    FOREIGN KEY (id_depot) REFERENCES depot(id)
);

CREATE TABLE panne(
    id INT PRIMARY KEY,
    date_debut DATE,
    date_fin DATE,
    id_moto INT,
    FOREIGN KEY (id_moto) REFERENCES moto(id) 
);

CREATE TABLE parametre_salaire(
    id INT PRIMARY KEY,
    versement_min INT,
    pourcentage1 INT,
    pourcentage2 INT
);

ALTER TABLE moto MODIFY id INT AUTO_INCREMENT;
ALTER TABLE livreur MODIFY id INT AUTO_INCREMENT;
ALTER TABLE depot MODIFY id INT AUTO_INCREMENT;
ALTER TABLE zone MODIFY id INT AUTO_INCREMENT;
ALTER TABLE tourner MODIFY id INT AUTO_INCREMENT;
ALTER TABLE panne MODIFY id INT AUTO_INCREMENT;
ALTER TABLE parametre_salaire MODIFY id INT AUTO_INCREMENT;