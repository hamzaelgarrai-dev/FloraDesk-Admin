<?php


function getPlantes($idCategorie = 0 , $search = '', $tri = 'nom_asc'){
    $sql = 'SELECT p.id, p.nom, p.prix, p.stock, p.seuil_alerte, c.nom AS categorie, (p.stock <= p.seuil_alerte) AS stock_critique 
    FROM plante p
    JOIN categorie c ON c.id = p.id_categorie
    WHERE 1 = 1';


    $values = [];

    if($idCategorie > 0){
        $sql = $sql . ' AND p.id_categorie = :id_categorie';
        $values['id_categorie'] = $idCategorie;
    }

    if($search != ''){
        $sql = $sql . ' AND p.nom LIKE :search';
        $values['search'] = '%' . $search . '%';

    }

    $AvailabaleTri = [
        'nom_asc'    => 'p.nom ASC',
        'nom_desc'   => 'p.nom DESC',
        'prix_asc'   => 'p.prix ASC',
        'prix_desc'  => 'p.prix DESC',
        'stock_asc'  => 'p.stock ASC',
        'stock_desc' => 'p.stock DESC',
    ];

    if (!isset($AvailabaleTri[$tri])) {
        $tri = 'nom_asc';
    }

    $sql = $sql . ' ORDER BY ' . $AvailabaleTri[$tri] . ', p.id';

    $request = getPdo()->prepare($sql);
    $request->execute($values);

    return $request->fetchAll();

}

function getPlante($id){
    $request = getPdo()->prepare(
        'SELECT id , nom , prix , stock , seuil_alerte, id_categorie
        FROM plante
        WHERE id = :id'
    );
    $request->execute(['id' => $id]);

    $plante = $request->fetch();

    if($plante === false){
        return null;
    }

    return $plante;
}

function addPlante($nom , $prix , $stock , $seuil , $id_categorie){

    $pdo = getPdo();

    $request = $pdo->prepare(
        'INSERT INTO plante (nom , prix , stock , seuil_alerte, id_categorie)
        VALUES (:nom, :prix, :stock, :seuil, :id_categorie)'
    );

    $request->execute([
        'nom'=>$nom, 'prix'=>$prix,
        'stock'=>$stock, 'seuil'=>$seuil,
        'id_categorie'=>$id_categorie,
    ]);

    return $pdo->lastInsertId();
}

function updatePlante($id , $nom , $prix , $stock , $seuil , $id_categorie){

$request = getPdo()->prepare(
    'UPDATE plante
     SET nom = :nom,
     prix = :prix,
     stock = :stock,
     seuil_alerte = :seuil,
     id_categorie = :id_categorie
    WHERE id = :id'
);

$request->execute([
    'nom'=>$nom, 'prix'=>$prix,
        'stock'=>$stock, 'seuil'=>$seuil,
        'id_categorie'=>$id_categorie, 'id' => $id
]);

}


function deletePlante($id){
    try {
        $request = getPdo()->prepare(
            'DELETE FROM plante WHERE id = :id'
        );
        $request->execute(['id' => $id]);
        return true;

        
    } catch (PDOException $e){
        if($e->getCode() == '23000'){
            return false;
        }
        
        throw $e;
    }
}