<?php
session_start();
include("conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['login'])) {

    $usuario  = trim($_POST['usuario'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // 🚫 Bloquear campos vacíos
    if ($usuario === "" || $password === "") {
        $mensaje = "Usuario y contraseña obligatorios";
    } else {

        $sql = "SELECT id_usuarios, nombre_usuario, id_rol
                FROM usuarios
                WHERE nombre_usuario = '$usuario'
                AND pasword_hash = '$password'
                AND activo = 1
                LIMIT 1";

        $resultado = mysqli_query($conexion, $sql);

        if (!$resultado) {
            die("Error SQL: " . mysqli_error($conexion));
        }

        // 🔐 VALIDACIÓN REAL
        if (mysqli_num_rows($resultado) === 1) {

            $fila = mysqli_fetch_assoc($resultado);

            $_SESSION['id_usuario'] = $fila['id_usuarios'];
            $_SESSION['usuario']   = $fila['nombre_usuario'];
            $_SESSION['id_rol']    = $fila['id_rol'];

            header("Location: prin.html");
            exit();

        } else {
            $mensaje = "Usuario o contraseña incorrectos";
        }
    }
}
?>




<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - AdolHealth</title>
    <link rel="stylesheet" href="login.css" />
</head>
<body>

<div class="login-container">
    <div class="login-card">

        <h2 class="title">AdolHealth</h2>
        <p class="subtitle">Acceso al sistema</p>

        <div class="logo-container">
            <img src="Logo2.png" alt="AdolHealth Logo">
        </div>

        <!-- FORMULARIO FUNCIONAL -->

<form method="POST" action="">


    <?php if($mensaje!=""){ ?>
        <div class="alert"><?php echo $mensaje; ?></div>
    <?php } ?>
    <div class="input-group">
    <label>Usuario</label>
   <div class="input-icon">
                    <input type="text" name="usuario" placeholder="Ingresa tu usuario" required>
                </div>
                </div>
    <div class="input-group">
    <label>Contraseña</label>
    <div class="input-icon">
                    <input type="password" name="password" placeholder="Ingresa tu contraseña" required>
                </div>
                  </div>

            <div class="botones-container">
    <button type="submit" name="login" class="btn-ah">
        Ingresar
    </button>
                <a href="rol.php" class="btn-ah">Registrar Usuario</a>
            </div>

        </form>
    </div>
</div>

</body>
</html>
