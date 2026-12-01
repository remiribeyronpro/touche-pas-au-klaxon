USE touche_pas_au_klaxon;SET SQL_SAFE_UPDATES = 0;

UPDATE employes
SET mot_de_passe = '$2y$12$7iNLIPK3fsGHQFAEyAoTNeyew0XQvTkkA3zH1zoAjTTnz1HlB7Qqi'
WHERE role = 'utilisateur';

UPDATE employes
SET mot_de_passe = '$2y$12$UVa0L8Ty1124ez4zBPXmZuY1m.7.69.VzWg67Y7zmS9CP9DvywlYK'
WHERE role = 'admin';

SELECT role, COUNT(*) AS nombre
FROM employes
GROUP BY role;
SET SQL_SAFE_UPDATES = 1;