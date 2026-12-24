<?php

require __DIR__ . '/../config.php';

function getLigneCommande($idCommande){

    $request = getPdo()->prepare( 'SELECT p.nom AS plante, lc.quantite, lc.prix_unitaire,
                lc.quantite * lc.prix_unitaire AS sous_total
         FROM ligne_commande lc
         JOIN plante p ON p.id = lc.id_plante
         WHERE lc.id_commande = :id');

         $request->execute(['id' => $idCommande]);

         return $request->fetchAll();

}