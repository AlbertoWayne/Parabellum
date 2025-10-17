<?php
    // log.php
    session_start();
    include('conexionMysql.php'); // Asegúrate de incluir tu archivo de conexión a la base de datos

    $user = $_POST['user'];
    $contraseña = $_POST['contrasena'];

    // Verificar si es un administrador
    $query_admin = "SELECT id FROM administradores WHERE nombre_usuario = '$user' AND contraseña = '$contraseña'";
    $result_admin = mysqli_query($conn, $query_admin);

    if (mysqli_num_rows($result_admin) > 0) {
        $row = mysqli_fetch_assoc($result_admin);
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_type'] = 'admin';
        echo json_encode(['success' => true, 'user_type' => 'admin', 'session_id' => session_id()]);
        exit;
    }

    // Verificar si es un cliente
    $query_cliente = "SELECT id FROM clientes WHERE nombre_usuario = '$user' AND contraseña = '$contraseña'";
    $result_cliente = mysqli_query($conn, $query_cliente);

    if (mysqli_num_rows($result_cliente) > 0) {
        $row = mysqli_fetch_assoc($result_cliente);
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_type'] = 'cliente';
        echo json_encode(['success' => true, 'user_type' => 'cliente', 'session_id' => session_id()]);
        exit;
    }

    // Si no coincide con ninguno
    echo json_encode(['success' => false, 'error' => 'Usuario o contraseña incorrectos']);
?>
