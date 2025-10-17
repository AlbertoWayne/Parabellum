<?php
/*
if(!empty($_POST["registro"])){
        if( empty($_POST['nommbre_usuario']) or 
            empty($_POST['nommbre_usuario']) or
            empty($_POST['nommbre_usuario']) or
            empty($_POST['nommbre_usuario']) or
            empty($_POST['nommbre_usuario']) or
            empty($_POST['nommbre_usuario']) or
        ){

        }
    }
*/

    

//include 'conexionMysql.php'; // Asegúrate de tener tu archivo de conexión incluido correctamente

    // Configurar el tipo de contenido de la respuesta
    header('Content-Type: application/json');

    $response = array();

    try {
        // Capturar los datos del formulario
        $nombre_usuario = $_REQUEST['nombre_usuario'];
        // $contraseña = $_POST['contraseña'];
        // $correo = $_POST['correo'];
        // $nombre = $_POST['nombre'];
        // $apellido_paterno = $_POST['apellido_paterno'];
        // $apellido_materno = $_POST['apellido_materno'];
        // $peso = $_POST['peso'];
        // $estatura = $_POST['estatura'];
        // $fecha_nacimiento = $_POST['fecha_nacimiento'];
        // $telefono = $_POST['telefono'];

        // // Verificar si el correo ya está registrado
        // $sql_verificar = "SELECT COUNT(*) AS count FROM clientes WHERE correo = :correo";
        // $stmt_verificar = $conexion->prepare($sql_verificar);
        // $stmt_verificar->bindParam(':correo', $correo);
        // $stmt_verificar->execute();
        // $count = $stmt_verificar->fetchColumn();

        $response[]=array(
            'nombre_usuario' => $nombre_usuario
        );

        
    } catch (PDOException $e) {
        $e->getMessage();
    }

    echo json_encode($response); // Devolver la respuesta en formato JSON

    
?>
