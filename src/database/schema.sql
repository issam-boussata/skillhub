CREATE DATABASE IF NOT EXISTS skillhub_db ;

USE skillhub_db ;
-- create table formateurs
CREATE TABLE IF NOT EXISTS formateurs
(   
    id INT AUTO_INCREMENT PRIMARY KEY ,
    nom  VARCHAR(50) NOT NULL, 
    prenom VARCHAR(50) NOT NULL , 
    email VARCHAR(100) UNIQUE , 
    telephone VARCHAR(20)
) ;

-- create table categories
CREATE TABLE IF NOT EXISTS categories
(
    id INT AUTO_INCREMENT PRIMARY KEY , 
    nom VARCHAR(50) UNIQUE , 
    descriptions TEXT
) ;


-- create table formations
CREATE TABLE IF NOT EXISTS formations
(
    id INT AUTO_INCREMENT PRIMARY KEY, 
    titre VARCHAR(50) , 
    descriptions  TEXT, 
    categorie_id INT NOT NULL , 
    formateur_id INT NOT NULL , 
    niveau ENUM('Débutant', 'Intermédiaire', 'Avancé') NOT NULL , 
    duree INT NOT NULL, 
    prix DECIMAL(10,2) NOT NULL , 
    date_debut DATE NOT NULL , 
    place INT NOT NULL , 
    imagee VARCHAR(250) , 
    statut ENUM('Disponible', 'Complet', 'Annulé') DEFAULT 'Disponible' , 
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP , 
    CONSTRAINT fk_formation_categorie FOREIGN KEY (categorie_id) REFERENCES categories(id) , 
    CONSTRAINT fk_formation_formateur FOREIGN KEY (formateur_id) REFERENCES formateurs(id)
) ;