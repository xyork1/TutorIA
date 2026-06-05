<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Recuperar contraseña | Tutor IA</title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/sb-admin-2/img/logo.png') ?>">
    <link href="<?= base_url('assets/sb-admin-2/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="<?= base_url('assets/sb-admin-2/css/sb-admin-2.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-gradient-primary">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <div class="row">
                        <div class="col-lg-6 d-none d-lg-block bg-password-image"></div>
                        <div class="col-lg-6">
                            <div class="p-5">
                                <div class="text-center mb-3">
                                    <img src="<?= base_url('assets/sb-admin-2/img/logo.png') ?>" alt="Tutor IA" style="width: 72px; height: 72px; object-fit: contain;">
                                </div>
                                <div class="text-center">
                                    <h1 class="h4 text-gray-900 mb-2">¿Olvidaste tu contraseña?</h1>
                                    <p class="mb-4">Ingresa tu correo registrado y te enviaremos las instrucciones.</p>
                                </div>
                                <?php if (session()->getFlashdata('error')): ?>
                                    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
                                <?php endif; ?>
                                <?php if (session()->getFlashdata('success')): ?>
                                    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
                                <?php endif; ?>
                                <form class="user" action="<?= base_url('forgot-password') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <div class="form-group"><input type="email" name="email" value="<?= esc(old('email')) ?>" class="form-control form-control-user" placeholder="Correo electrónico"></div>
                                    <button type="submit" class="btn btn-primary btn-user btn-block">Enviar recuperación</button>
                                </form>
                                <?php if (session()->getFlashdata('reset_link')): ?>
                                    <div class="mt-3 alert alert-info small">Link de prueba: <a href="<?= esc(session()->getFlashdata('reset_link')) ?>" target="_blank">Abrir enlace</a></div>
                                <?php endif; ?>
                                <hr>
                                <div class="text-center"><a class="small" href="<?= base_url('login') ?>">Volver al login</a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="<?= base_url('assets/sb-admin-2/vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/sb-admin-2/vendor/jquery-easing/jquery.easing.min.js') ?>"></script>
<script src="<?= base_url('assets/sb-admin-2/js/sb-admin-2.min.js') ?>"></script>
</body>
</html>