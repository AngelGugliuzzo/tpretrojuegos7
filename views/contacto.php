

<!DOCTYPE html>
<html lang="es">
    


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Retrojuegos</title>
    <link rel="stylesheet" href="estilos/estilos.css">
</head>





<?php
//require_once "validaciones/validar_contactos.php";

function validarNombre($nombre) {
    return preg_match("/^[a-zA-ZÁÉÍÓÚáéíóúÑñ\s]+$/", $nombre);
}

function validarApellido($apellido) {
    return preg_match("/^[a-zA-ZÁÉÍÓÚáéíóúÑñ\s]+$/", $apellido);
}

function validarCorreo($correo) {
    return filter_var($correo, FILTER_VALIDATE_EMAIL);
}

function validarTelefono($telefono) {
    return preg_match("/^\+?[0-9\s\-]+$/", $telefono);
}



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST["nombre"] ?? '');
    $apellido = trim($_POST["apellido"] ?? '');
    $correo = trim($_POST["correo"] ?? '');
    $telefono = trim($_POST["telefono"] ?? '');
    $msj = trim($_POST["msj"] ?? '');

    $errores = [];

    if (!validarNombre($nombre)) {
        $errores[] = "El nombre debe contener solo letras y espacios.";
    }

    if (!validarApellido($apellido)) {
        $errores[] = "El apellido debe contener solo letras y espacios.";
    }

    if (!validarCorreo($correo)) {
        $errores[] = "El correo no es válido.";
    }

    if (!validarTelefono($telefono)) {
        $errores[] = "El teléfono solo puede contener números, +, espacios o guiones.";
    }

    if (empty($errores)) {
        echo "<h3>Formulario enviado correctamente</h3>";
        // Aquí podrías guardar en BD, enviar mail, etc.
    } else {
        echo "<h3>Errores encontrados:</h3><ul>";
        foreach ($errores as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul>";
    }
}
?>





<body>
    <header>
        <h2>Contáctenos</h2>
        <hr>
    </header>

    <form action="" method="POST">
        <!-- Nombre y Apellido -->
        <div class="form-row">
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" name="nombre" id="nombre" placeholder="Coloque aquí su nombre" maxlength="30" required>
            </div>

            <div class="form-group">
                <label for="apellido">Apellido:</label>
                <input type="text" name="apellido" id="apellido" placeholder="Ingrese su apellido" maxlength="30" required>
            </div>
        </div>

        <!-- Correo y Teléfono -->
        <div class="form-row">
            <div class="form-group">
                <label for="correo">Email:</label>
                <input type="email" name="correo" id="correo" placeholder="ejemplo@correo.com" required>
            </div>

            <div class="form-group">
                <label for="telefono">Tel. Celular:</label>
                <input type="tel" name="telefono" id="telefono" placeholder="+54 11 1234 5678"
                    pattern="^\+?[0-9\s\-]{10,20}$"
                    title="Ingrese un número válido con código de país, por ejemplo: +54 11 1234 5678"
                    required>
            </div>
        </div>

        <!-- Comentarios -->
        <div class="form-row">
            <div class="form-group" style="width: 100%;">
                <label for="msj">Comentarios:</label>
                <textarea name="msj" id="msj" placeholder="Escriba aquí su mensaje o consulta..."></textarea>
            </div>
        </div>

        <div style="text-align: center;">
            <input type="submit" value="Enviar">
        </div>
    </form>
</body>
</html>








