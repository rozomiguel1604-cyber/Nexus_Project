<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include("connection.php");
$con = connection(); // asegúrate que connection() retorna mysqli

// validar que venga por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Acceso inválido. Use el formulario.");
}

// recoger datos (sin espacios en las claves)
$name      = isset($_POST['name']) ? trim($_POST['name']) : '';
$lastname  = isset($_POST['lastname']) ? trim($_POST['lastname']) : '';
$username  = isset($_POST['username']) ? trim($_POST['username']) : '';
$password  = isset($_POST['password']) ? $_POST['password'] : '';
$email     = isset($_POST['email']) ? trim($_POST['email']) : '';

// validaciones básicas
if (empty($name) || empty($lastname) || empty($username) || empty($password) || empty($email)) {
    die("Faltan campos obligatorios.");
}

// opcional: validar email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Email inválido.");
}

// encriptar contraseña
$pwd_hash = password_hash($password, PASSWORD_DEFAULT);

// usar sentencia preparada (más seguro)
$sql = "INSERT INTO users (name, lastname, username, password, email) VALUES (?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($con, $sql);
if (!$stmt) {
    die("Error preparando consulta: " . mysqli_error($con));
}
mysqli_stmt_bind_param($stmt, "sssss", $name, $lastname, $username, $pwd_hash, $email);
$ok = mysqli_stmt_execute($stmt);
if ($ok) {
    mysqli_stmt_close($stmt);
    header("Location: index.php");
    exit();
} else {
    die("Error al insertar: " . mysqli_error($con));
}
