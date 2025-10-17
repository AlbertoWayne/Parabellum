<?php
    // logout.php
    session_start();
    session_unset();
    session_destroy();
    header("Location: index.html"); // Redireccionar a la página de inicio de sesión
    exit();
?>
