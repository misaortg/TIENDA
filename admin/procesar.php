<?php
session_start();
include("../includes/db.php");

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Validar que existan los datos
if (!isset($_POST['usuario']) || !isset($_POST['clave'])) {
    $_SESSION['error'] = "Faltan datos del formulario.";
    header("Location: login.php");
    exit();
}

$usuario = trim($_POST['usuario']);
$clave   = trim($_POST['clave']);

// Verifica que no estén vacíos
if (empty($usuario) || empty($clave)) {
    $_SESSION['error'] = "Por favor completa todos los campos.";
    header("Location: login.php");
    exit();
}

// Consulta preparada
$sql = "SELECT * FROM usuarios WHERE usuario = ? AND Clave = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $usuario, $clave);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
    // Inicio de sesión exitoso
    $_SESSION['admin'] = $usuario;
    header("Location: panel.php");
    exit();
} else {
    $_SESSION['error'] = "Usuario o contraseña incorrectos.";
    header("Location: login.php");
    exit();
}
?>