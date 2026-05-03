<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/inicio_de_sesion_Admin.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <title>Bienvenido</title>
</head>
<body>
    <div class="container w-100">
        <div class="row">
            <div class=" fondo col-12 col-sx-6 col-sm-12" style="height: 570px;">
                <div class="logo text-center">
                    <p><img src="../imagenes/logo.png" width="90" alt="">All In One</p>
                </div>
                <h2 class="text-center" class="fw-bold">Administrador</h2>
                <div class="text-center usuario">
                    <i class='bx bx-user'></i>
                </div>
                <!--LOGIN-->
                <form action="http://localhost/proyecto/conexion/Iniciar_Sesion.php" method="post">
                    <div class="mb-3 mx-4">
                        <label for="Identificacion" class="form-label"></label>
                        <input name="usuario" type="text" class="form-control" id="identificacion" placeholder="N°Identificacion">
                    </div>
                    <div class="mb-3 mx-4">
                        <label for="contraseña" class="form-label"></label>
                        <input name="password" type="password" class="form-control" id="contraseña" placeholder="Contraseña">
                    </div>
                    <div class="mb-3 form-check mx-4">
                        <input type="checkbox" name="connected" class="form-check-input">
                        <label id="conectado" for="connected" class="form-check-label">Mantenerme conectado</label>
                    </div>
                    <div class="row">
                        <div class="col-12 col-sm-12 col-md-6 mx-4">
                            <p id="parrafo2"><a href="../html/codigo_recuperacion.php" class="link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" id="selector">Olvide mi contraseña</a></p>
                        </div>
                    </div>
                    <div class="sesion">
                        <button type="submit">Iniciar sesion</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>