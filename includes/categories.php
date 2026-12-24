<?php

require __DIR__ . '../config.php';


function getCategories(){

    return getPdo()->query('SELECT id , nom FROM categorie ORDER BY nom')->fetchAll();

}