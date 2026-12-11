<?php
// Obtener la URL base del proyecto
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$script_name = dirname($_SERVER['SCRIPT_NAME']);
$base_url = $protocol . '://' . $host . $script_name;

// Redirigir a la carpeta public
$redirect_url = $base_url . '/public/';
header('Location: ' . $redirect_url);
exit();
?>
