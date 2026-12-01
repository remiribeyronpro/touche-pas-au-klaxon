USE touche_pas_au_klaxon;

-- Mots de passe de démonstration hachés avec bcrypt

SET @password_user = '$2y$12$7iNLIPK3fsGHQFAEyAoTNeyew0XQvTkkA3zH1zoAjTTnz1HlB7Qqi';

SET @password_admin = '$2y$12$UVa0L8Ty1124ez4zBPXmZuY1m.7.69.VzWg67Y7zmS9CP9DvywlYK';

-- Importation des 20 employés

INSERT INTO employes
(nom, prenom, telephone, email, mot_de_passe, role)
VALUES
('Martin', 'Alexandre', '0612345678', 'alexandre.martin@email.fr', @password_user, 'utilisateur'),
('Dubois', 'Sophie', '0698765432', 'sophie.dubois@email.fr', @password_user, 'utilisateur'),
('Bernard', 'Julien', '0622446688', 'julien.bernard@email.fr', @password_user, 'utilisateur'),
('Moreau', 'Camille', '0611223344', 'camille.moreau@email.fr', @password_user, 'utilisateur'),
('Lefèvre', 'Lucie', '0777889900', 'lucie.lefevre@email.fr', @password_user, 'utilisateur'),
('Leroy', 'Thomas', '0655443322', 'thomas.leroy@email.fr', @password_user, 'utilisateur'),
('Roux', 'Chloé', '0633221199', 'chloe.roux@email.fr', @password_user, 'utilisateur'),
('Petit', 'Maxime', '0766778899', 'maxime.petit@email.fr', @password_user, 'utilisateur'),
('Garnier', 'Laura', '0688776655', 'laura.garnier@email.fr', @password_user, 'utilisateur'),
('Dupuis', 'Antoine', '0744556677', 'antoine.dupuis@email.fr', @password_user, 'utilisateur'),
('Lefebvre', 'Emma', '0699887766', 'emma.lefebvre@email.fr', @password_user, 'utilisateur'),
('Fontaine', 'Louis', '0655667788', 'louis.fontaine@email.fr', @password_user, 'utilisateur'),
('Chevalier', 'Clara', '0788990011', 'clara.chevalier@email.fr', @password_user, 'utilisateur'),
('Robin', 'Nicolas', '0644332211', 'nicolas.robin@email.fr', @password_user, 'utilisateur'),
('Gauthier', 'Marine', '0677889922', 'marine.gauthier@email.fr', @password_user, 'utilisateur'),
('Fournier', 'Pierre', '0722334455', 'pierre.fournier@email.fr', @password_user, 'utilisateur'),
('Girard', 'Sarah', '0688665544', 'sarah.girard@email.fr', @password_user, 'utilisateur'),
('Lambert', 'Hugo', '0611223366', 'hugo.lambert@email.fr', @password_user, 'utilisateur'),
('Masson', 'Julie', '0733445566', 'julie.masson@email.fr', @password_user, 'utilisateur'),
('Henry', 'Arthur', '0666554433', 'arthur.henry@email.fr', @password_user, 'utilisateur');

-- Création du compte administrateur

INSERT INTO employes
(nom, prenom, telephone, email, mot_de_passe, role)
VALUES
('Administrateur', 'Admin', '0600000000', 'admin@klaxon.test', @password_admin, 'admin');

-- Vérification des employés

SELECT id, nom, prenom, email, role
FROM employes;

-- Vérification du nombre de comptes par rôle

SELECT role, COUNT(*) AS nombre
FROM employes
GROUP BY role;

-- Vérification du nombre total de comptes

SELECT COUNT(*) AS nombre_comptes
FROM employes;