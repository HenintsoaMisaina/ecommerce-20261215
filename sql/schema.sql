CREATE TABLE categorie (
id INTEGER PRIMARY KEY AUTOINCREMENT,
nom TEXT NOT NULL
);
INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');


CREATE TABLE produit (
id INTEGER PRIMARY KEY AUTOINCREMENT,
nom TEXT NOT NULL,
prix REAL NOT NULL,
description TEXT,
note INTEGER,
photo TEXT,
categorie_id INTEGER NOT NULL,
FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);
INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
('Chemise homme',    45.00, 'Chemise en coton',      4, 'men-01.jpg',   1),
('Veste homme',     120.00, 'Veste de mi-saison',    5, 'men-02.jpg',   1),
('Pull homme',       60.00, 'Pull en maille',        4, 'men-03.jpg',   1),
('Robe femme',       75.00, 'Robe légère',           5, 'women-01.jpg', 2),
('Veste femme',     110.00, 'Veste cintrée',         4, 'women-02.jpg', 2),
('Chemisier femme',  50.00, 'Chemisier fluide',      4, 'women-03.jpg', 2),
('T-shirt enfant',   20.00, 'T-shirt en coton',      4, 'kid-01.jpg',   3),
('Pull enfant',      35.00, 'Pull chaud',            5, 'kid-02.jpg',   3),
('Veste enfant',     55.00, 'Veste avec fermeture',  4, 'kid-03.jpg',   3);