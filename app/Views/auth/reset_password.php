
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Restablecer contraseña | Tutor IA</title>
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
                                    <h1 class="h4 text-gray-900 mb-2">Restablecer contraseña</h1>
                                    <p class="mb-4">Establece tu nueva contraseña.</p>
                                </div>
                                <?php if (session()->getFlashdata('error')): ?>
                                    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
                                <?php endif; ?>
                                <?php if (session()->getFlashdata('success')): ?>
                                    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
                                <?php endif; ?>
                                <form class="user" action="<?= base_url('reset-password') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="email" value="<?= esc($email) ?>">
                                    <div class="form-group"><input type="password" name="password" class="form-control form-control-user" placeholder="Nueva contraseña"></div>
                                    <div class="form-group"><input type="password" name="password_confirm" class="form-control form-control-user" placeholder="Confirma la contraseña"></div>
                                    <button type="submit" class="btn btn-primary btn-user btn-block">Restablecer contraseña</button>
                                </form>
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
