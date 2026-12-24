<?php

require_once __DIR__ . '/config/db.php' ;
$pages = ['create' => '/pages/create.php' , 'edit' => '/pages/edit.php' , 'formations' => '/pages/formations.php' , 'show' => '/pages/show.php'] ;
$page = $_GET['page'] ?? 'formations' ;

if (array_key_exists($page , $pages)) {
    
    $content = $pages[$page]  ;
} else {
 
    $content = '/pages/formations.php'  ;
}



?>
<!DOCTYPE html>
<html lang="en">
<?php require_once __DIR__ . '/includes/header.php' ; ?>
<body class="bg-canvas font-sans text-ink">
<?php 
require_once __DIR__ . '/includes/navbar.php' ; 
require_once __DIR__ . $content  ; 

?>
</body>
</html>