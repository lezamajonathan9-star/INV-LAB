<?php
include '../CONEXION/conexion.php';
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $usuario = $_POST['usuario'];
    $pass_plana = $_POST['contrasena'];
    
    // VALIDACIÓN: Mínimo 7 caracteres, 1 mayúscula, 1 signo especial
    $patron = '/^(?=.*[A-Z])(?=.*[\W]).{7,}$/';

    if (!preg_match($patron, $pass_plana)) {
        $mensaje = "<p style='color:red;'>La contraseña debe tener al menos 7 caracteres, una mayúscula y un signo especial.</p>";
    } else {
        // 1. Verificar si el usuario ya existe
        $checkSql = "SELECT IdUsuario FROM usuarios WHERE Usuario = ?";
        $stmtCheck = $conexion->prepare($checkSql);
        $stmtCheck->bind_param("s", $usuario);
        $stmtCheck->execute();
        $resCheck = $stmtCheck->get_result();

        if ($resCheck->num_rows > 0) {
            $mensaje = "<p style='color:red;'>El usuario <b>$usuario</b> ya existe. Elige otro.</p>";
        } else {
            // 2. Proceder con el registro
            $pass_encriptada = password_hash($pass_plana, PASSWORD_DEFAULT);
            $rol = "Usuario"; 
            $activo = 1;

            $sql = "INSERT INTO usuarios (NombreCompleto, Usuario, Contrasena, Rol, FechaCreacion, Activo) 
                    VALUES (?, ?, ?, ?, NOW(), ?)";
            
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("ssssi", $nombre, $usuario, $pass_encriptada, $rol, $activo);

            if ($stmt->execute()) {
                $mensaje = "<p style='color:green;'>¡Registro exitoso! <a href='login.php'>Inicia sesión aquí</a></p>";
            } else {
                $mensaje = "<p style='color:red;'>Error al registrar: " . $stmt->error . "</p>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Crear Usuario</title>
    <link rel="stylesheet" href="../CSS/styles.css">
</head>

<body>
    <div class="login-container">
        <div class="login-box">
            <h2 class="title-ingresar">Crear Nuevo Usuario</h2>
            <p style="font-size: 0.85em; color: #555; text-align: center;">Requisito: Mínimo 7 caracteres, 1 mayúscula y
                1 símbolo.</p>

            <form id="registerForm" method="POST" action="Register.php">
                <label for="txtNombre">Nombre Completo:</label>
                <input type="text" id="txtNombre" name="nombre" required>

                <label for="txtUsuario">Usuario (Username):</label>
                <input type="text" id="txtUsuario" name="usuario" required>

                <label for="txtContrasena">Contraseña:</label>
                <input type="password" id="txtContrasena" name="contrasena" required>

                <label for="txtConfirmarContrasena">Confirmar Contraseña:</label>
                <input type="password" id="txtConfirmarContrasena" name="confirmar_contrasena" required>

                <div id="lblMensajeRegistro" class="mensaje-info">
                    <?php echo $mensaje; ?>
                </div>

                <div class="login-actions">
                    <button type="submit" class="btn-primary">Registrarme</button>
                </div>
            </form>

            <div class="register-link">
                <p>¿Ya tienes cuenta? <a href="login.php">Iniciar Sesión</a></p>
            </div>
        </div>
    </div>

    <script>
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        const pass = document.getElementById('txtContrasena').value;
        const confirmPass = document.getElementById('txtConfirmarContrasena').value;
        const mensaje = document.getElementById('lblMensajeRegistro');

        // Regla JS: Al menos 7 caracteres, 1 mayúscula, 1 especial
        const regex = /^(?=.*[A-Z])(?=.*[\W]).{7,}$/;

        if (!regex.test(pass)) {
            e.preventDefault();
            mensaje.innerHTML =
                "<p style='color:red;'>La contraseña debe tener al menos 7 caracteres, una mayúscula y un signo especial.</p>";
        } else if (pass !== confirmPass) {
            e.preventDefault();
            mensaje.innerHTML = "<p style='color:red;'>Las contraseñas no coinciden.</p>";
        }
    });
    </script>
    <style>
    body {
        background-image: url('../IMG/FONDO.png');
        background-size: cover;
        background-repeat: no-repeat;
        background-attachment: fixed;
        background-position: center;
    }
    </style>
</body>

</html>