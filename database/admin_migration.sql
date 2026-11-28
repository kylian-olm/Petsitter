-- À exécuter une fois après petsitter.sql. Le compte admin est attribué manuellement.
ALTER TABLE Utilisateur ADD COLUMN is_admin BOOLEAN NOT NULL DEFAULT FALSE;
-- Exemple après inscription de votre compte : UPDATE Utilisateur SET is_admin = TRUE WHERE email = 'admin@exemple.fr';
