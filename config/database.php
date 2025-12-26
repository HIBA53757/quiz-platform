
<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=school_management", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo " connected";
} catch (PDOException $e) {
    echo "error" ;
}

?>