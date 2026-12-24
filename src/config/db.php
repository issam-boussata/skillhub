<?php 

    $host = 'mysql' ;
    $db_name = 'skillhub_db' ;
    $user_name = 'root' ;
    $password ='root' ;

    $dsn = "mysql:host=$host;dbname=$db_name;charset=utf8mb4" ;

    try {

        $pdo = new PDO($dsn , $user_name , $password) ;


    } catch (PDOException $e) {

        error_log(e->getMessage()) ;
    }


?>