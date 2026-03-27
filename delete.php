<?php

require __DIR__ . '/users/users.php';


if (!isset($_POST['id'])) {
  
    include 'partials/header.php';
    include "partials/not_found.php";
    exit; // Detenemos la ejecución aquí
}

// Procesamos la eliminación
$userId = $_POST['id'];
deleteUser($userId);


header("Location: index.php");
exit; 
?>