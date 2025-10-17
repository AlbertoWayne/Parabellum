<?php
	session_start();
	if (!isset($_SESSION['user_id'])) {
		header("Location: iniciarSesion.html");
		exit();
	}
?>

<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title>Parabellum | Administrar equipamiento</title>
		<link rel="stylesheet" href="css/bootstrap/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="css/style.css">
		<link rel="stylesheet" href="css/bootstrap/bootstrap-icons.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
	</head>

	<body>
		<div class="container">
			<div class="principal">

				<!-- MENÚ -->
				<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top barra-nav">
					<div class="container-fluid">
					  <!--ICONO DE BARRA-->
					  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
						<span class="navbar-toggler-icon"></span>
					  </button>
				  
					  <!--BARRA DE NAVEGACIÓN -->
					  <div class="collapse navbar-collapse" id="navbarCollapse">
							<ul class="navbar-nav me-auto mb-2 mb-lg-0 ">
						  		<li class="nav-item">
									<a href="index.html" class="nav-link">
							 	 		<img class="logo" src="img/logo_parabellum.png">
									</a>
						  		</li>
								<li></li>
								<li></li>
								<li class="nav-item">
									<a href="index.html" class="nav-link" id="inicio">Inicio</a>
								</li>
								<li class="nav-item">
									<a href="administrarEquipamiento.html" class="nav-link" id="adminEquip">Administrar equipamiento</a>
								</li>
								<li class="nav-item">
									<a href="administrarHorarios.html" class="nav-link" id="admninHora">Administrar horarios</a>
								</li>
								<li class="nav-item">
									<a href="visualizarReportes.html" class="nav-link" id="verReportes">Visualizar reportes</a>
								</li>
								<li class="nav-item">
									<a href="" class="nav-link" id="cerrarSesion">Cerrar sesión</a>
								</li>
							</ul>
					  </div>
					</div>
				</nav>
				<!-- FIN MENÚ -->

				<br>
				<br>
				
				<!-- ESLOGAN -->
				<div class="section bg-dark text-black mb-4 my-4 p-md-5 p-4 fondo-cine ">
					<div class="col-12 right" >
						<img  class="logo" src="img/logo_parabellum.png">
						<h1 class="display-4 fst-italic "></h1>
						<p class="lead my-3" ><strong>El mejor gimnasio de México</strong></p>
						
					</div>
				</div>
				<!-- FIN ESLOGAN-->

				<!--FORMULARIO ADMINISTRAR EQUIPAMIENTO-->
				<div id="formulario">
					<h3>Administrar equipamiento</h3>
					<br>
					<form>
					  <div class="grid-container">
						<div class="grid-item">
						  <label for="nombreNMaquina">Agregar equipamiento</label>
						  <input type="text" id="nombreNMaquina" placeholder="Nombre de la máquina">
						</div>
						<div class="grid-item">
						  <label for="estadoNMaquina">Selecciona el estado del nuevo equipamiento:</label>
						  <select id="estadoNMaquina" name="estadoNMaquina">
							<option value="opcion1">Funcionando</option>
							<option value="opcion2">No disponible</option>
							<option value="opcion3">En mantenimiento</option>
						  </select>
						</div>
						<div class="grid-container"></div>
						<div class="grid-item">
						  <label for="nombreMaquina">Modificar equipamiento</label>
						  <input type="text" id="nombreMaquina" placeholder="Nombre de la máquina">
						</div>
						<div class="grid-item">
						  <label for="estadoMaquina">Selecciona el nuevo estado del equipamiento:</label>
						  <select id="estadoMaquina" name="estadoMaquina">
							<option value="opcion1">Funcionando</option>
							<option value="opcion2">No disponible</option>
							<option value="opcion3">En mantenimiento</option>
						  </select>
						</div>
						<div class="grid-item full-width">
						  <button type="submit">Ver equipamiento</button>
						</div>
					  </div>
					</form>
					<br>
				  </div>
				<!--FIN FORMULARIO ADMINISTRAR EQUIPAMIENTO-->

				<!--lOGO FINAL-->
				<div class="col-12 section bg-custom text-black mb-4 my-4  p-4">
					<img  class="logo" src="img/logo_parabellum.png">
				</div>
				<!--FIN lOGO FINAL-->
			</div>
		</div>

		<!--PIE DE PÁGINA-->
		<footer class="bg-dark footer-cine w-100">
			<div class="container">
			  <h5>Siguenos en nuestras redes sociales</h5>
			  <div class="icono">
					<i class="fab fa-facebook icono"></i>
					<i class="fab fa-twitter icono"></i>
					<i class="fab fa-whatsapp icono"></i>
					<i class="fab fa-instagram icono"></i>
					<i class="fab fa-youtube icono"></i>
			  </div>
			</div>
		</footer>
		<!--FIN PIE DE PÁGINA-->

		<script type="text/javascript" src="css/bootstrap/js/bootstrap.bundle.js"></script>
	</body>
</html>