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
		<title>Parabellum | Menú</title>
		
		<link rel="stylesheet" href="css/bootstrap/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="css/style.css">
		<link rel="stylesheet" href="css/bootstrap/bootstrap-icons.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
		<script type="text/javascript" src="funciones.js"></script>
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
									<a href="menuCliente.html" class="nav-link">
										<img class="logo" src="img/logo_parabellum.png">
									</a>
								</li>
								<li></li>
								<li></li>
								<li></li>
								<li></li>
								<li></li>
								<li></li>						
								<li class="nav-item">
									<a href="menuCliente.html" class="nav-link" id="inicio">Inicio</a>
								</li>
								<li class="nav-item">
									<a href="actualizarPerfil.html" class="nav-link" id="autenticar">Actualizar perfil</a>
								</li>
								<li class="nav-item">
									<a href="administrarMembresia.html" class="nav-link">Administrar membresía</a>
								</li>
								<li class="nav-item">
									<button onclick="cerrarSesion()">Cerrar sesión</button>
									
								</li>
							</ul>
						</div>
					</div>
				</nav>
				<!-- FIN MENÚ -->

				<br>
				<br>
				<br>

				<!-- CARRUSEL -->
				<div class="carousel slide" data-bs-ride="carousel" id="promociones">
					<div class="carousel-indicators">
						<button type="button" data-bs-target="#promociones" data-bs-slide-to="0" class="active" arial-label="Slide 1"></button>
						<button type="button" data-bs-target="#promociones" data-bs-slide-to="1" class="active" arial-label="Slide 2"></button>
						<button type="button" data-bs-target="#promociones" data-bs-slide-to="2" arial-label="Slide 3"></button>
						<button type="button" data-bs-target="#promociones" data-bs-slide-to="3" arial-label="Slide 4"></button>
						<button type="button" data-bs-target="#promociones" data-bs-slide-to="4" arial-label="Slide 5"></button>
						<button type="button" data-bs-target="#promociones" data-bs-slide-to="5" arial-label="Slide 6"></button>
						<button type="button" data-bs-target="#promociones" data-bs-slide-to="6" arial-label="Slide 7"></button>
					</div>
					<div class="carousel-inner">
						<div class="carousel-item active">
							<a href="iniciarsesion.html" class="btn btn-primary btn-sm"><img src="img/promo1.jpeg"></a>
						</div>
						<div class="carousel-item">
							<a href="iniciarsesion.html" class="btn btn-primary btn-sm"><img src="img/promo2.jpg"></a>
						</div>
						<div class="carousel-item">
							<a href="iniciarsesion.html" class="btn btn-primary btn-sm"><img src="img/promo3.jpg"></a>
						</div>
						<div class="carousel-item">
							<a href="iniciarsesion.html" class="btn btn-primary btn-sm"><img src="img/promo4.jpg"></a>
						</div>
						<div class="carousel-item">
							<a href="iniciarsesion.html" class="btn btn-primary btn-sm"><img src="img/promo5.jpg"></a>
						</div>
						<div class="carousel-item">
							<a href="iniciarsesion.html" class="btn btn-primary btn-sm"><img src="img/promo6.jpg"></a>
						</div>
						<div class="carousel-item">
							<a href="iniciarsesion.html" class="btn btn-primary btn-sm"><img src="img/promo7.jpg"></a>
						</div>
					</div>

					<button class="carousel-control-prev" type="button" data-bs-target="#promociones" data-bs-slide="prev">
						<span class="carousel-control-prev-icon"></span>
						<span class="visually-hidden">Previous</span>
					</button>

					<button class="carousel-control-next" type="button" data-bs-target="#promociones" data-bs-slide="next">
						<span class="visually-hidden">Next</span>
						<span class="carousel-control-next-icon"></span>
					</button>
				</div>
				<!-- FIN CARRUSEL -->

				<!--ESLOGAN -->
				<div class="section bg-dark text-black mb-4 my-4 p-md-5 p-4 fondo-cine ">
					<div class="col-12 right" >
						<img  class="logo" src="img/logo_parabellum.png">
						<h1 class="display-4 fst-italic "></h1>
						<p class="lead my-3" ><strong>El mejor gimnasio de México</strong></p>
						
					</div>
				</div>
				<!-- FIN ESLOGAN -->
				
				<!-- PLANES -->
				<div class="container-fluid bg-dark text-white" id="cartelera-cine">
					<div>
						<span class="titulo"><h1>Los mejores planes para ti</h1></span>
					</div>
					<div class="row justify-content-center bg-dark barra-nav d-flex align-items-center text-white">
						<div >
							<div class="planes">
								<table class="table table-dark table-striped">
									<tr>
										<th>Planes</th>
										<th>Flash Member</th>
										<th>Zoom Member</th>
										<th>Reverse Member</th>
									</tr>
									<tr>
										<td>Entrena con 3 amigos al mes</td>
										<td>Sí</td>
										<td>No</td>
										<td>No</td>
									</tr>
									<tr>
										<td>Sillones de masaje</td>
										<td>Sí</td>
										<td>Sí</td>
										<td>Sí</td>
									</tr>
									<tr>
										<td>Actividades grupales</td>
										<td>Sí</td>
										<td>Sí</td>
										<td>No</td>
									</tr>
									<tr>
										<td>Acceso a regaderas</td>
										<td>Sí</td>
										<td>Sí</td>
										<td>Sí</td>
									</tr>
								</table>
							</div>
						</div>
					</div>
				</div>
				
				<!--FIN PLANES -->

				<!--LOGO FINAL-->
				<div class="col-12 section bg-custom text-black mb-4 my-4 p-md-5 p-4">
					<img  class="logo" src="img/logo_parabellum.png">
				</div>
				<!--FIN LOGO FINAL-->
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
		<!--FIN DE PIE DE PÁGINA-->

		<script type="text/javascript" src="css/bootstrap/js/bootstrap.bundle.js"></script>
	</body>
</html>