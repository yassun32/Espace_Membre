
USE espace_membre;

-- 1. Insert formations
INSERT INTO formations (nom) VALUES
('Développement web'),
('Design graphique'),
('Data'),
('Cybersécurité');

-- 2. Insert membres
-- Password de test : Membre2026
-- Hash généré avec password_hash()

INSERT INTO membres
(nom, prenom, email, password, id_formation)
VALUES
('Martin', 'Léa', 'lea.martin@example.com',
 '$2y$12$C80gykszNJuKaTBqTyHFW.zslUqADs.sobikZ7c0Hf/.PWu/kkJ/m', 1),

('Bernard', 'Hugo', 'hugo.bernard@example.com',
 '$2y$12$C80gykszNJuKaTBqTyHFW.zslUqADs.sobikZ7c0Hf/.PWu/kkJ/m', 1),

('Laurent', 'Emma', 'emma.laurent@example.com',
 '$2y$12$C80gykszNJuKaTBqTyHFW.zslUqADs.sobikZ7c0Hf/.PWu/kkJ/m', 2),

('Moreau', 'Lucas', 'lucas.moreau@example.com',
 '$2y$12$C80gykszNJuKaTBqTyHFW.zslUqADs.sobikZ7c0Hf/.PWu/kkJ/m', 1),

('Petit', 'Chloé', 'chloe.petit@example.com',
 '$2y$12$C80gykszNJuKaTBqTyHFW.zslUqADs.sobikZ7c0Hf/.PWu/kkJ/m', 3),

('Roux', 'Nathan', 'nathan.roux@example.com',
 '$2y$12$C80gykszNJuKaTBqTyHFW.zslUqADs.sobikZ7c0Hf/.PWu/kkJ/m', 2);

-- 3. Insert connexions
INSERT INTO connexions (id_membre, date_connexion)
VALUES
-- Léa : 3 connexions
(1, '2026-12-21 09:05:00'),
(1, '2026-12-22 09:10:00'),
(1, '2026-12-24 14:30:00'),

-- Hugo : 2 connexions
(2, '2026-12-21 09:12:00'),
(2, '2026-12-23 10:00:00'),

-- Emma : 1 connexion
(3, '2026-12-22 08:55:00'),

-- Chloé : 2 connexions
(5, '2026-12-23 16:20:00'),
(5, '2026-12-24 09:00:00');
