<?php
include("conexion.php");

$mensaje = "";

/* Métodos anticonceptivos */
$metodos = mysqli_query($conexion, "SELECT id_metodo, nombre FROM metodos_anticonceptivos");

/* Guardar historial ginecológico */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {


    $nombre = $_POST['nombre'] ?? null;
    $tipo = $_POST['tipo'] ?? null;
    $descripcion = strtoupper(trim($_POST['descripcion'] ?? ''));

   if ($nombre == "" || $tipo == "") {
        $mensaje = "Completa los campos obligatorios";
    } else {

        $sql = "INSERT INTO metodosanticonceptivos
        (nombre, tipo, descripcion)
        VALUES
        ('$nombre','$tipo','$descripcion')";

        if (mysqli_query($conexion, $sql)) {
            $mensaje = "Metodo Anticonceptivo guardado correctamente";
        } else {
            $mensaje = "Error: " . mysqli_error($conexion);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Metodos Anticonceptivo - AdolHealth</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="historial.css">
</head>
<body>

<header class="header">
    <h1>AdolHealth</h1>
    <nav>
        <a href="prin.html">Inicio</a>
    </nav>
</header>

<section class="form-section">
<div class="form-container">

<h2>Metodos Anticonceptivo</h2>
<p>Registro especializado de salud reproductiva</p>

<?php if($mensaje!=""){ ?>
<div class="alert"><?php echo $mensaje; ?></div>
<?php } ?>

<form method="POST" class="form-grid">


<div class="input-group">
<label>Nombre</label>
<input type="text" name="nombre">
</div>

<div class="input-group">
<label>Tipo</label>
<input type="text" name="tipo">
</div>

<div class="input-group full">
<label>Descripcion</label>
<textarea name="descripcion"></textarea>
</div>

<div class="full">
<button type="submit" name="guardar" class="btn-form">
Guardar Historial
</button>
</div>

</form>
</div>
</section>

<footer>
<p>© 2025 AdolHealth</p>
</footer>

</body>
</html>
