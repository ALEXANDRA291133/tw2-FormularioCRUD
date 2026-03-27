<?php
// 1. Carga de lógica SIEMPRE al principio
require __DIR__ . '/users/users.php';

if (!isset($_GET['id'])) {
    include 'partials/header.php'; // Aquí sí lo incluimos porque mostraremos un error visual
    include "partials/not_found.php";
    exit;
}

$userId = $_GET['id'];
$user = getUserById($userId);

if (!$user) {
    include 'partials/header.php';
    include "partials/not_found.php";
    exit;
}

$errors = [
    'name' => "",
    'username' => "",
    'email' => "",
    'phone' => "",
    'website' => "",
];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = array_merge($user, $_POST);
    $isValid = validateUser($user, $errors);

    if ($isValid) {
        $user = updateUser($_POST, $userId);
        uploadImage($_FILES['picture'], $user);
        
        
        header("Location: index.php");
        exit; 
    }
}


include 'partials/header.php'; 
?>

<?php include '_form.php' ?>