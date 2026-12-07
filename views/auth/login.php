<?php
$cempresa = '';
$empresa = new \App\View\Components\AlmacenComponent($cempresa);

$seriesconfigurable = empty($_SESSION['config']['seriesconfigurable']) ? 'N' : $_SESSION['config']['seriesconfigurable'];
$mostrarContabilidad = count(cargarmenucontabilidad()) > 0;
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <link rel="icon" href="img/Sysven.png">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión | SYSVEN</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
     <link rel="stylesheet" href="https://companiasysven.com/css/login.css">
</head>

<body class="login-modern">
    <div class="login-background">
        <div class="bg-circle circle-one"></div>
        <div class="bg-circle circle-two"></div>
        <div class="bg-circle circle-three"></div>
    </div>
    <main class="login-container">
        <!-- PANEL IZQUIERDO -->
        <section class="login-brand">
            <div class="brand-content">
                <div class="brand-logo">
                    <img src="/img/Sysven.png" alt="SYSVEN">
                    <span>SYSVEN</span>
                </div>
                <div class="brand-description">
                    <span class="brand-tag">
                        <i class="fas fa-chart-line"></i>
                        SISTEMA DE GESTIÓN EMPRESARIAL
                    </span>
                    <h1>
                        Gestiona tu negocio.
                        <span>Impulsa tu crecimiento.</span>
                    </h1>
                    <p>
                        Administra tus operaciones, controla tus ventas
                        y toma mejores decisiones desde una sola plataforma.
                    </p>
                </div>
                <div class="brand-illustration">
                    <div class="illustration-card card-main">
                        <div class="illustration-header">
                            <span>Panel de gestión</span>
                            <i class="fas fa-ellipsis-h"></i>
                        </div>
                        <div class="illustration-chart">
                            <div class="chart-bar bar-one"></div>
                            <div class="chart-bar bar-two"></div>
                            <div class="chart-bar bar-three"></div>
                            <div class="chart-bar bar-four"></div>
                            <div class="chart-bar bar-five"></div>
                            <div class="chart-bar bar-six"></div>
                        </div>
                        <div class="illustration-footer">
                            <span><i class="fas fa-circle"></i> Operaciones</span>
                            <span>SYSVEN</span>
                        </div>
                    </div>
                    <div class="floating-icon icon-one">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <div class="floating-icon icon-two">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <div class="floating-icon icon-three">
                        <i class="fas fa-boxes"></i>
                    </div>
                </div>
                <div class="brand-footer">
                    <i class="fas fa-shield-alt"></i>
                    Tecnología para una gestión más eficiente.
                </div>
            </div>
        </section>
        <!-- PANEL DERECHO -->
        <section class="login-form-section">
            <div class="login-card">
                <div class="mobile-logo">
                    <img src="/img/Sysven.png" alt="SYSVEN">
                    <span>SYSVEN</span>
                </div>
                <div class="form-heading">
                    <div class="welcome-icon">
                        <i class="fas fa-user-lock"></i>
                    </div>
                    <h2>¡Bienvenido!</h2>
                    <p>Ingresa tus credenciales para continuar.</p>
                </div>
                <form action="/login" method="post" id="formLogin">
                    <!-- USUARIO Y CONTRASEÑA -->
                    <div class="row">
                        <!-- USUARIO -->
                        <div class="col-md-6">
                            <div class="form-group-modern">
                                <label for="usuario">Usuario</label>
                                <div class="modern-input">
                                    <i class="fas fa-user input-icon"></i>
                                    <input
                                        value="<?php echo htmlspecialchars($inputs['usuario'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                        type="text"
                                        class="<?php echo isset($errores['usuario']) ? 'input-error' : ''; ?>"
                                        id="usuario"
                                        name="usuario"
                                        placeholder="Ingresa tu usuario"
                                        onkeyup="mayusculas(this)"
                                        autocomplete="username"
                                        autofocus>
                                </div>
                                <?php if (isset($errores['usuario'])): ?>
                                    <div class="modern-error">
                                        <?php foreach ($errores['usuario'] as $valor): ?>
                                            <div>
                                                <i class="fas fa-exclamation-circle"></i>
                                                <?php echo $valor; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <!-- CONTRASEÑA -->
                        <div class="col-md-6">
                            <div class="form-group-modern">
                                <label for="password">Contraseña</label>
                                <div class="modern-input">
                                    <i class="fas fa-lock input-icon"></i>
                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        class="<?php echo isset($errores['password']) ? 'input-error' : ''; ?>"
                                        placeholder="Ingresa tu contraseña"
                                        autocomplete="current-password">
                                    <button type="button" class="password-toggle"
                                        onclick="mostrarContrasena()"
                                        aria-label="Mostrar u ocultar contraseña">
                                        <i class="fas fa-eye" id="iconPassword"></i>
                                    </button>
                                </div>
                                <?php if (isset($errores['password'])): ?>
                                    <div class="modern-error">
                                        <?php foreach ($errores['password'] as $valor): ?>
                                            <div>
                                                <i class="fas fa-exclamation-circle"></i>
                                                <?php echo $valor; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <!-- ALMACÉN -->
                    <div class="form-group-modern">
                        <label>
                            <i class="fas fa-warehouse label-icon"></i>
                            Seleccione:
                        </label>
                        <div class="component-container">
                            <?php echo $empresa->render(); ?>
                        </div>
                    </div>
                    <!-- TIPO DE ACCESO -->
                    <?php if ($mostrarContabilidad): ?>
                        <div class="form-group-modern">
                            <label for="cmbtipoacceso">
                                <i class="fas fa-user-shield label-icon"></i>
                                Tipo de acceso
                            </label>
                            <div class="modern-select">
                                <select id="cmbtipoacceso" name="cmbtipoacceso">
                                    <option value="T">ADMINISTRATIVA</option>
                                    <option value="C">CONTABILIDAD</option>
                                </select>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                    <?php endif; ?>
                    <!-- BOTÓN INGRESAR -->
                    <button type="submit" id="btningresar" class="btn-login">
                        <span>Ingresar al sistema</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                    <div class="login-security">
                        <i class="fas fa-lock"></i>
                        Acceso seguro a tu plataforma empresarial
                    </div>
                </form>
            </div>
            <div class="login-copyright">
                © <?php echo date('Y'); ?> SYSVEN. Todos los derechos reservados.
            </div>
        </section>
    </main>
    <!-- /.login-box -->
    <!-- jQuery -->
    <script src="plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="dist/js/adminlte.min.js"></script>
    <!-- Aplicacion -->
    <script src="js/app.js"></script>
</body>
<script>
    $("#usuario").focus();

    function mostrarContrasena() {
        var tipo = document.getElementById("password");
        if (tipo.type == "password") {
            tipo.type = "text";
        } else {
            tipo.type = "password";
        }
    }
</script>

</html>