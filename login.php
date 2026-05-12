<?php
session_start();
include '../CONEXION/conexion.php'; 

$mensajeError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuarioInput = $_POST['usuario'];
    $passInput = $_POST['contrasena'];

    // Eliminamos la validación del rol en el WHERE para que lo busque solo por usuario
    $sql = "SELECT IdUsuario, NombreCompleto, Rol, Contrasena, FotoPerfil FROM usuarios 
            WHERE Usuario = ? AND Activo = 1";
    
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $usuarioInput); // Solo pasamos el usuario
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($row = $resultado->fetch_assoc()) {
        if (password_verify($passInput, $row['Contrasena'])) {
            setcookie("usuario_guardado", $usuarioInput, time() + (30 * 24 * 60 * 60), "/");
            
            $_SESSION['id_usuario'] = $row['IdUsuario'];
            $_SESSION['NombreCompleto'] = $row['NombreCompleto']; 
            $_SESSION['rol'] = $row['Rol']; // El sistema guarda el rol que viene de la BD
            $_SESSION['FotoPerfil'] = $row['FotoPerfil'];
            $_SESSION['usuario_login'] = $usuarioInput; 

            header("Location: ../PLANTILLA/Dashboard.php"); 
            exit();
        } else {
            $mensajeError = "Contraseña incorrecta.";
        }
    } else {
        $mensajeError = "Usuario no encontrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión - INV LAB</title>
    <link rel="stylesheet" href="../CSS/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="background-image"></div>

    <div class="login-container">
        <div class="login-box">
            <div class="logo">
                <img src="../IMG/INVLAB.png" alt="Logo" class="inv-logo">
            </div>

            <form method="POST" action="login.php">
                <label>Usuario:</label>
                <input type="text" name="usuario" required
                    value="<?php echo isset($_COOKIE['usuario_guardado']) ? $_COOKIE['usuario_guardado'] : ''; ?>">

                <label>Contraseña:</label>
                <div class="password-wrapper" style="position: relative;">
                    <input type="password" name="contrasena" id="inputPassword" required style="width: 100%;"
                        pattern="(?=.*[A-Z])(?=.*[\W]).{7,}"
                        title="Mínimo 7 caracteres, una mayúscula y un signo especial">
                    <span id="togglePassword"
                        style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #666;">
                        <i class="fa-solid fa-eye" id="eyeIcon"></i>
                    </span>
                </div>
                <!--
                <label>Rol de Acceso:</label>
                <select name="rol">
                    <option value="Usuario">Usuario</option>
                    <option value="Administrador">Administrador</option>
                </select>
-->
                <button type="submit" class="btn-primary">Entrar</button>
            </form>

            <?php if ($mensajeError != ""): ?>
            <p style="color: red; text-align: center; margin-top: 10px;">
                <?php echo $mensajeError; ?>
            </p>
            <?php endif; ?>

            <div class="register-link">
                <p>¿No tienes cuenta? <a href="Register.php">Regístrate aquí</a></p>
            </div>
        </div>
    </div>

    <script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#inputPassword');
    const eyeIcon = document.querySelector('#eyeIcon');

    togglePassword.addEventListener('click', function() {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        eyeIcon.classList.toggle('fa-eye');
        eyeIcon.classList.toggle('fa-eye-slash');
    });
    </script>

</body>
<style>
body {
    background-image: url('../IMG/FONDO.png');
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed;
    background-position: center;
}

.password-wrapper input {
    box-sizing: border-box;
}
</style>

</html>