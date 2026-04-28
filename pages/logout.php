<?php
require_once 'auth.php';

$_SESSION = [];
session_destroy();

// Adapter selon l'emplacement du fichier
// Si logout.php est dans /pages/, redirige vers ../index.php
// Si logout.php est à la racine, redirige vers index.php
$redirect = file_exists('../index.php') ? '../index.php' : 'index.php';
header("Location: $redirect");
exit();