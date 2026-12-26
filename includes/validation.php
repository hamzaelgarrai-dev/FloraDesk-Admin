<?php

function lirePost($key){

    $valeur = $_POST[$key] ?? '';

    if(!is_string($valeur)){
        return '';
    }

    return trim($valeur);
}


function validerPlantes($nom , $prix , $stock , $seuil, $idCategorie, $categories){
    $erreurs = [];

    if($nom === ''){
        $erreurs['nom'] = 'the name field cant be empty';
    }elseif(mb_strlen($nom) > 35){
        $erreurs['nom'] = "the name must be less than 35 charachters";
    }

    if($prix === ''){
        $erreurs[$prix] = 'the price field cant be empty';
    }
    elseif(!preg_match('/^\d{1,8}([.,]\d{1,2})?$/', $prix)|| (float) str_replace(',', '.', $prix) <= 0){
        $erreurs[$prix] = 'the price must be a positive number ';
    }

    if($stock === ''){
        $erreurs[$stock] = 'the stock field cant be empty';
    }elseif(!preg_match('/^\d{1,9}$/', $stock)){
         $erreurs[$stock] = 'the stock must be a positive number ';
    }

    if ($seuil === '') {
        $erreurs['seuil'] = 'the seuil filed cant be empty.';
    } elseif (!preg_match('/^\d{1,9}$/', $seuil)) {
        $erreurs['seuil'] = 'Le seuil doit être un nombre entier supérieur ou égal à 0.';
    }


    if($idCategorie === ''){
        $erreurs['categorie'] = 'the categorie filed cant be empty.';
    }else{
        $existe = false;

        foreach($categories as $categorie){
            if($categorie['id'] == $idCategorie){
                $existe = true;
            }
        }

        if(!$existe){
            $erreurs['categorie']= 'this categorie doesnt exist';
        }
    }

    return $erreurs;

}