<?php

require __DIR__ . '/../config.php';


function getCommandes($idClient = 0 , $statut){
    $sql = 'SELECT co.id, co.date_commande, co.statut, c.nom AS client,
                   SUM(lc.quantite * lc.prix_unitaire) AS total
            FROM commande co
            JOIN client c ON c.id = co.id_client
            JOIN ligne_commande lc ON lc.id_commande = co.id
            WHERE 1 = 1';


    $values = [];

    if($idClient > 0 ){
        $sql = $sql . ' AND co.id_client = :id_client';
        $values['id_client'] = $idClient; 
    }

    if($statut != ''){
        $sql = $sql . ' AND co.statut = :statut';
        $values['statut'] = $statut; 
    }

    $sql = $sql . ' GROUP BY co.id, co.date_commande, co.statut, c.nom
                    ORDER BY co.date_commande DESC, co.id DESC';


    $request = getPdo()->prepare($sql);

    $request->execute($values);

    return $request->fetchAll();
}