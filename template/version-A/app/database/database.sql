CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(50),
    description VARCHAR(255),
    image VARCHAR(100)
);


INSERT INTO categorie (nom, description, image) VALUES
('Femmes', 'Des détails soignés, du jour au soir.',
 '/assets/images/women-01.jpg'),

('Hommes', 'Des basiques solides et quelques audaces.',
 '/assets/images/men-02.jpg'),

('Enfants', 'Confortable, résistant, prêt pour la récré.',
 '/assets/images/kid-01.jpg'),

('Accessoires', 'Sacs, casquettes et petits détails.',
 '/assets/images/baner-right-image-04.jpg');

CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(50),
    prix INTEGER,
    description VARCHAR(255),
    photo VARCHAR(100),
    categorie_id INTEGER,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);


INSERT INTO produit
(nom, prix, description, photo, categorie_id)
VALUES

('New Green Jacket', 75.00,
 'Veste verte, coupe droite.',
 '/assets/images/women-01.jpg', 1),

('Classic Dress', 45.00,
 'Robe simple, du jour au soir.',
 '/assets/images/women-02.jpg', 1),

('Spring Collection', 130.00,
 'Ensemble de printemps.',
 '/assets/images/women-03.jpg', 1),

('Classic Spring', 120.00,
 'Tenue de printemps.',
 '/assets/images/men-01.jpg', 2),

('Air Force 1 X', 90.00,
 'Basket basse blanche, talon et semelle noirs.',
 '/assets/images/men-02.jpg', 2),

('Love Nana ''20', 150.00,
 'Sweat à capuche.',
 '/assets/images/men-03.jpg', 2),

('School Collection', 80.00,
 'Tenue d''école.',
 '/assets/images/kid-01.jpg', 3),

('Summer Cap', 12.00,
 'Casquette d''été.',
 '/assets/images/kid-02.jpg', 3),

('Classic Kid', 30.00,
 'Tenue enfant, résistante.',
 '/assets/images/kid-03.jpg', 3);