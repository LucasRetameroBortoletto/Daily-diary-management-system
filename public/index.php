<?php require_once __DIR__ . '/../config/Database.php';?>

<?php 

try {
    Database::getConn();
} catch(PDOException $e) {
    
}

?>