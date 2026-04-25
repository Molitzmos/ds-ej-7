<?php

$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena'];
if ($usuario == "admin" && $contrasena == "admin") {
    echo "Bienvenido admin";
} else {
    echo "Usuario o contraseña incorrectos";
}