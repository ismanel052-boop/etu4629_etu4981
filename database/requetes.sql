-- Liste des motos et du livreur correspndant + kilomètre + recette + carburant

SELECT DATE(t.date_debut) AS jour,
       m.matricule,
       m.marque,
       l.nom,
       t.recette,
       t.carburant
FROM tourner as t
JOIN moto as m
ON t.id_moto = m.id
JOIN livreur l
ON t.id_livreur = l.id
JOIN distance as d
ON (d.id_zone = t.id_zone AND d.id_depot = t.id_depot)
ORDER BY jour, m.id;


-- Total du montant bénéfice par moto, avec bénéfice = recette − carburant

SELECT m.marque, 
       m.matricule,
       SUM(t.recette - t.carburant) as bénefice,
       SUM(t.recette),
       SUM(t.carburant)
FROM moto m
JOIN tourner t
ON t.id_moto = m.id
GROUP BY m.id;

-- Total du montant bénéfice par jour

SELECT SUM(t.recette - t.carburant) as bénefice,
       SUM(t.recette),
       SUM(t.carburant)
FROM tourner t
GROUP BY t.date_debut;

-- Tournées les plus rentables par jour

SELECT t.id,
       SUM(t.recette - t.carburant) as bénefice,
       SUM(t.recette),
       SUM(t.carburant)
FROM tourner t
GROUP BY t.date_debut 
ORDER BY bénefice DESC
LIMIT 5;