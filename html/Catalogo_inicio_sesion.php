<?php
session_start();
if (empty($_SESSION['usuario'])) {
    header('Location: ../html/Inicio_sesion_Admin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>All In One</title>
  <link rel="stylesheet" href="../css/catalogo_admin_inicio_de_sesion.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="shortcut icon" href="../imagenes/logo_empresa_1.png" type="image/png">

</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark" style="background-color:rgb(44, 44, 105);">
    <div class="container-fluid">
      <img id="logo" src="../imagenes/logo.png" width="95px" alt="">
      <p class="nombre">All <br> In One</p>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav  mb-2 mb-lg-3 ">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle ms-4" href="#" id="contenido" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Impresoras
            </a>
            <ul class="dropdown-menu" aria-labelledby="contenido" style="background-color:rgb(44, 44, 105);">
              <li><a class="dropdown-item" href="../html/catalogo_videos_admin.php" id="repuestos">Videos</a></li>
              <li>
                <hr class="dropdown-divider bg-light">
              </li>
              <li><a class="dropdown-item" href="#" id="contacto">Contactanos aqui</a></li>
            </ul>
          </li>
        </ul>
        <ul class="navbar-nav me-2 mb-2 mb-lg-3 mx-3 ">
          <li class="nav-item dropdown ">
            <a class="nav-link dropdown-toggle " href="#" id="contenido" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Historiales
            </a>
            <ul class="dropdown-menu" aria-labelledby="contenido" style="background-color:rgb(44, 44, 105);">
              <li><a class="dropdown-item" href="../html/Ordenes_de_servicio.php" id="repuestos">Ordenes de servicio</a></li>
              <li><a class="dropdown-item" href="../html/historial_de_clientes.php" id="contacto">Historial de clientes</a></li>
            </ul>
          </li>
        </ul>

        <ul class="navbar-nav me-2 mb-2 mb-lg-3 ">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle ms-4" href="#" id="contenido" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class='bx bx-plus'></i>
              Agregar
            </a>
            <ul class="dropdown-menu" aria-labelledby="contenido" style="background-color:rgb(44, 44, 105);">
              <li><a class="dropdown-item" href="../html/agregar_video.php" id="repuestos">Video</a></li>
              <li><a class="dropdown-item" href="../html/Agrega_impresora.php" id="contacto">Impresora</a></li>
            </ul>
          </li>
        </ul>
        <ul class="navbar-nav me-auto  mb-2 mb-lg-3">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle ms-4" href="#" id="contenido" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Registrar
            </a>
            <ul class="dropdown-menu" aria-labelledby="contenido" style="background-color:rgb(44, 44, 105);">
              <li><a class="dropdown-item" href="../html/registrar_Usuario.php" id="repuestos">Usuario</a></li>
              <li><a class="dropdown-item" href="../html/Formulario_orden_de_servicio.php" id="contacto">Orden de servicio</a></li>

              <li><a class="dropdown-item" href="../html/Registrar_impresora.php" id="contacto">Impresora</a></li>
            </ul>
          </li>
        </ul>
        <ul class="navbar-nav me-4 mb-2 mb-lg-3">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle ms-4" href="#" id="contenido" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class='bx bx-user-circle' id="icon_user"></i>
            </a>
            <ul class="dropdown-menu" aria-labelledby="contenido" style="background-color:rgb(44, 44, 105);">
              <li><a class="dropdown-item" href="#" id="repuestos">Mi perfil</a></li>
              <li><a class="dropdown-item" href="../conexion/Cerrar_Sesion.php" id="contacto">Cerrar sesion</a></li>
            </ul>
          </li>
        </ul>

        <form class="d-flex ms-1 mb-2 mx-4">
        <input  id="buscador" class="form-control me-3" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-warning" type="submit"><i class='bx bx-search'></i></button>
        </form>
      </div>
    </div>
  </nav>



  <!--Se muestran las imagenes o videos al cliente y al administrador-->

  <div class="row row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 justify-content-evenly" id="contenedor-repuestos">
    <div class="col-sm-12 col-md-4 col-lg-3 repuesto1 mt-5 mx-2" style="display: none;" id="repuesto-original">
      <figure>
        <h5 class="mt-3"></h5>
        <img class="repuesto mt-3" src="" height="160" alt="">
        <figcaption class="figure-caption mt-1">
          <p class="align-content-end"></p>
      </figure>
      <div class="btn">
        <i class='bx bxs-edit-alt' id="editar"></i>
        <i class='bx bxs-message-alt-x' id="eliminar"></i>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-12">
      <nav aria-label="Page">
        <ul class="pagination justify-content-center mt-4" id="paginationList"></ul>
      </nav>
    </div>
  </div>



  <!---------------------------------REDES SOCIALES----------------------------------------------------------------->
  
  <footer>
    <div class="row">
      <div class="redes">
        <hr class="mt-5">
        <ul class="redes">
          <span class="facebook"><a href="#"><i class='bx bxl-facebook'></i></a></span>
          <span class="whatsapp"><a href="#"><i class='bx bxl-whatsapp'></i></a></span>
          <span class="gmail"><a href="#"><i class='bx bxl-gmail'></i></a></span>
        </ul>
      </div>
    </div>
  </footer>
 


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  <script src="../indexJs/CatalogoVizualizacionCliente.js" ></script>
</body>

</html>