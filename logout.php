<?php
/* logout.php */

/* Iniciamos la sesión */
session_start();

/* Eliminamos todas las variables */
$_SESSION = [];

/* Destruimos la sesión */
session_destroy();

/* Redirigimos al login */
header("Location: login.php");
exit;
?>