/*
$(document).ready(function(){
    $('#botonRegistro').click(function(){
        var datos = $('#formularioRegistro').serialize();

        $.ajax({
            type:"POST",
            url: 'registro.php',
            data:datos,
            success:function(r){
                if(r==1){
                    alert("agregado con exito");
                }else{
                    alert("Fallo el server");
                }
            }
        });
        return false;
    });
});
*/

var x = $(document);
x.ready(inicializarEventos);


function inicializarEventos(){
    console.log("inciializacion de datos");
    var x = $("#botonRegistro");
    x.click(registrarse);
}


function registrarse(){
    var nombre = $("#nombre_usuario").val();
    console.log(nombre);

    $.getJSON("registro.php", {nombre_usuario: nombre}, llegadaDatos);
}


function llegadaDatos(datos){
    console.log(datos);

    datos.forEach(element => {
        console.log(element.nombre_usuario);
    });
}



// $(document).ready(function(){
//     //$("#initS").on("click", iniciarSesion);
//     $("#botonRegistro").on("click", registrarse);

//     // Función para crear cuenta
//     function registrarse(){
//         var nombre_usuario = $("#nombre_usuario").val();
//         var contraseña = $("#contraseña").val();
//         //var contraseña2 = $("#contraseña2").val();
//         var correo = $("#correo").val();
//         var nombre = $("#nombre").val();
//         var apellido_paterno = $("#apellido_paterno").val();
//         var apellido_materno = $("#apellido_materno").val();
//         var peso = $("#peso").val();
//         var estatura = $("#estatura").val();
//         var fecha_nacimiento = $("#fecha_nacimiento").val();
//         var telefono = $("#telefono").val();

//         if (nombre_usuario !== '' && contraseña !== '' && correo !== '' && nombre !== '' && apellido_paterno !== '' && apellido_materno !== '' && peso !== '' && estatura !== '' && fecha_nacimiento !== '' && telefono !== '') {
//             var datos = {
//                 nombre_usuario: nombre_usuario,
//                 contraseña: contraseña,
//                 correo: correo,
//                 nombre: nombre,
//                 apellido_paterno: apellido_paterno,
//                 apellido_materno: apellido_materno,
//                 peso: peso,
//                 estatura: estatura,
//                 fecha_nacimiento: fecha_nacimiento,
//                 telefono: telefono
//             };
            
//             $.ajax({
//                 type: "POST",   
//                 url: 'registro.php',
//                 data: datos,
//                 dataType: 'json',
//                 success: function (response){
//                     if (response.success){
//                         alert(response.success);
//                         window.location.href = 'iniciarsesion.html';
//                     } else {
//                         alert(response.error);
//                     }
//                 },
//                 error: function (xhr, status, error){
//                     console.error("Error al enviar datos: " + error);
//                     alert("Error al tratar de enviar datos");
//                 }
//             });
//         } else {
//             alert("Las contraseñas deben coincidir y todos los campos deben estar llenos.");
//         }
//     }
// });


/* 

    // Función para iniciar sesión
    function iniciarSesion() {
        var usuario = $("#nombre_usuario").val().trim();
        var contraseña = $("#contraseña").val().trim();

        $.ajax({
            url: '../Modelo/log.php',
            method: 'POST',
            data: {
                user: usuario,
                contrasena: contraseña
            },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    console.log("Inicio de sesión exitoso");
                    // Almacenar el ID de sesión en sessionStorage
                    sessionStorage.setItem('idU', response.session_id);
                    // Redireccionar según el tipo de usuario
                    if (response.session_id > 2) {
                        window.location.href = 'VistaUsuario.html';
                    } else {
                        window.location.href = 'VistaAdmin.html';
                    }
                } else {
                    console.log("Error: " + response.error);
                    alert("Usuario o contraseña incorrectos");
                }
            },
            error: function () {
                alert("Error al tratar de enviar datos");
            }
        });
    }

    // Función para cerrar sesión
    function cerrarSesion() {
        sessionStorage.clear();
        sessionStorage.setItem('idU', '0');
        console.log("Se ha cerrado sesión");
        window.location.href = 'index.html';
    }

    // Manejador para el enlace de sesión
    $("#sesionLink").on("click", function (e) {
        e.preventDefault();
        toggleSesion();
    });

    // Función para alternar sesión
    window.toggleSesion = function () {
        var userID = sessionStorage.getItem('idU');
        if (userID && userID !== '0') {
            cerrarSesion();
        } else {
            window.location.href = 'index.html';
        }
    };

});
*/