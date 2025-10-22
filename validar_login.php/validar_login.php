<?php
include("conexion.php");
session_start();

$usuario = $_POST['usuario'];
$password = $_POST['password'];

$sql = "SELECT * FROM usuarios WHERE usuario='$usuario' AND password='$password'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    $row = $resultado->fetch_assoc();
    $_SESSION['usuario'] = $row['usuario'];
    $_SESSION['rol'] = $row['rol'];
    header("Location: dashboard.php");
} else {
    echo "<script>alert('Usuario o contraseña incorrectos'); window.location='index.php';</script>";
}
?>
