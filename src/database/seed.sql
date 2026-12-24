USE skillhub_db ;


-- remplire tableau categories
INSERT INTO categories (nom , descriptions) VALUES 
('Développement Web', 'Apprendre la création des sites et applications web'),
('Design', 'Apprendre le design graphique et UX/UI'),
('Marketing Digital', 'Développer les compétences en marketing numérique'),
('Data', 'Analyser et exploiter les données'),
('Management', 'Développer les compétences en gestion et leadership');



-- remplire tableau formateurs
INSERT INTO formateurs (nom , prenom , email , telephone) VALUES 
('Alami', 'Ahmed', 'ahmed.alami@gmail.com', '0612345678'),
('Bennani', 'Sara', 'sara.bennani@gmail.com', '0623456789'),
('Tazi', 'Youssef', 'youssef.tazi@gmail.com', '0634567890'),
('Idrissi', 'Salma', 'salma.idrissi@gmail.com', '0645678901'),
('Amrani', 'Omar', 'omar.amrani@gmail.com', '0656789012'),
('Fassi', 'Nadia', 'nadia.fassi@gmail.com', '0667890123');


-- remplire table formations
INSERT INTO formations 
(titre, descriptions, categorie_id, formateur_id, niveau , duree, prix, date_debut, place, imagee, statut) 
VALUES 
(
'Développement Web avec HTML et CSS',
'Apprendre les bases de la création des pages web.',
1, 1, 'Débutant',
30, 1500, '2027-01-10', 20,
'https://images.unsplash.com/photo-1498050108023-c5249f4df085',
'Disponible'
),

(
'JavaScript Moderne',
'Maîtriser JavaScript et la manipulation du DOM.',
1, 1, 'Intermédiaire',
40, 2200, '2027-01-15', 15,
'https://images.unsplash.com/photo-1627398242454-45a1465c2479',
'Disponible'
),

(
'PHP et MySQL',
'Créer des applications web dynamiques avec PHP et MySQL.',
1, 3, 'Intermédiaire',
45, 2500, '2027-02-01', 12,
'https://images.unsplash.com/photo-1515879218367-8466d910aaa4',
'Disponible'
),

(
'Laravel Framework',
'Développer des applications web avec Laravel.',
1, 3, 'Avancé',
50, 3000, '2027-02-15', 0,
'https://images.unsplash.com/photo-1498050108023-c5249f4df085',
'Complet'
),

(
'UI/UX Design avec Figma',
'Apprendre à concevoir des interfaces modernes.',
2, 2, 'Débutant',
35, 1800, '2027-01-20', 18,
'https://images.unsplash.com/photo-1586717791821-3f44a563fa4c',
'Disponible'
),

(
'Adobe Photoshop',
'Maîtriser la retouche photo et la création graphique.',
2, 2, 'Intermédiaire',
30, 1600, '2027-02-05', 0,
'https://images.unsplash.com/photo-1572044162444-ad60f128bdea',
'Complet'
),

(
'Social Media Marketing',
'Créer et gérer des campagnes sur les réseaux sociaux.',
3, 4, 'Débutant',
25, 1200, '2027-01-25', 25,
'https://images.unsplash.com/photo-1460925895917-afdab827c52f',
'Disponible'
),

(
'SEO et Référencement',
'Améliorer la visibilité des sites web sur Google.',
3, 4, 'Intermédiaire',
30, 1700, '2027-02-10', 15,
'https://images.unsplash.com/photo-1432888622747-4eb9a8efeb07',
'Disponible'
),

(
'Introduction à Python Data',
'Apprendre Python pour analyser les données.',
4, 5, 'Débutant',
40, 2000, '2027-01-18', 20,
'https://images.unsplash.com/photo-1551288049-bebda4e38f71',
'Disponible'
),

(
'Data Analysis avec Power BI',
'Créer des tableaux de bord et analyser les données.',
4, 5, 'Avancé',
45, 2800, '2027-02-20', 10,
'https://images.unsplash.com/photo-1551288049-bebda4e38f71',
'Annulé'
),

(
'Gestion de Projet Agile',
'Apprendre les méthodes Agile et Scrum.',
5, 6, 'Intermédiaire',
25, 1900, '2027-01-30', 15,
'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40',
'Disponible'
),

(
'Leadership et Communication',
'Développer les compétences de leadership.',
5, 6, 'Avancé',
20, 1300, '2027-02-25', 8,
'https://images.unsplash.com/photo-1521737711867-e3b97375f902',
'Disponible'
);