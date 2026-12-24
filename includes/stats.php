<?php
 

 function getReference(){
    $pdo = getPdo();

    $ref = $pdo->query(
        'SELECT COUNT(*) AS total_refernce FROM categorie'
    );

    return $ref->fetch();


 }
 function getTotalPlants(){
    $pdo = getPdo();

     $total = $pdo->query(
        'SELECT COUNT(*) AS total_plantes FROM plante
        ');

    return $total->fetch();
 }



function getTotalUnits(){
    $pdo = getPdo();

    $total = $pdo->query(
        'SELECT SUM(stock) AS total_units FROM plante'
    );
}

function getInventoryValue(){
    $pdo = getPdo();

    $value = $pdo->query(
        'SELECT SUM(prix * stock) AS total_value FROM plante'
    );

    return $value->fetch();
}