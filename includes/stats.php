<?php

function getReference()
{
    return getPdo()->query('SELECT COUNT(*) FROM plante')->fetchColumn();
}


function getTotalUnits()
{
    return getPdo()->query('SELECT COALESCE(SUM(stock), 0) FROM plante')->fetchColumn();
}


function getInventoryValue()
{
    return getPdo()->query('SELECT COALESCE(SUM(prix * stock), 0) FROM plante')->fetchColumn();
}

function getChiffreAffaires()
{
    return getPdo()->query(
        "SELECT COALESCE(SUM(lc.quantite * lc.prix_unitaire), 0)
         FROM ligne_commande lc
         JOIN commande co ON co.id = lc.id_commande
         WHERE co.statut = 'livrée'"
    )->fetchColumn();
}