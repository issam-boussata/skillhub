<?php

function getFormations($pdo  , $search=null , $categorie=null  , $trie=null ){

    $sql = 
        'SELECT 
            formations.id AS formation_id , 
            formations.titre , 
            formations.descriptions , 
            formations.niveau , 
            formations.duree , 
            formations.prix , 
            formations.date_debut, 
            formations.place, 
            formations.imagee, 
            formations.statut , 
            
            formateurs.nom AS formateur_nom , 
            formateurs.prenom AS formateur_prenom , 
            formateurs.email AS formateur_email , 
            formateurs.telephone , 
            
            categories.nom AS categorie_nom , 
            categories.descriptions AS categorie_description

        FROM formations 
        INNER JOIN formateurs 
        ON formations.formateur_id = formateurs.id 
        INNER JOIN categories 
        ON formations.categorie_id = categories.id  ; 
    ' ;
    
    $stmt = $pdo->prepare($sql) ;

    if (isset($id) &&  0 <= $id ) {
        $sql .= 'WHERE formations.id = :id_formation ' ;
    }

    $stmt->execute() ;

    return  $stmt->fetchAll() ;
}





function getFormationById($pdo  , $id  ){

    $sql = 
        'SELECT 
            formations.id AS formation_id , 
            formations.titre , 
            formations.descriptions , 
            formations.niveau , 
            formations.duree , 
            formations.prix , 
            formations.date_debut, 
            formations.place, 
            formations.imagee, 
            formations.statut , 
            
            formateurs.nom AS formateur_nom , 
            formateurs.prenom AS formateur_prenom , 
            formateurs.email AS formateur_email , 
            formateurs.telephone , 
            
            categories.nom AS categorie_nom , 
            categories.descriptions AS categorie_description

        FROM formations 
        INNER JOIN formateurs 
        ON formations.formateur_id = formateurs.id 
        INNER JOIN categories 
        ON formations.categorie_id = categories.id  WHERE formations.id = :id ; 
    ' ;
    
    $stmt = $pdo->prepare($sql) ;



    $stmt->execute(['id' => $id]) ;

    return  $stmt->fetch(PDO::FETCH_ASSOC) ;
}