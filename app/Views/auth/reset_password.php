<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Restablecer contraseña</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background-color: #ffffff; font-family: 'Arial Rounded MT Bold', sans-serif; }
    .container { max-width: 400px; margin-top: 100px; }
    h2 { text-align: center; font-weight: 700; }
    .btn-success { width: 100%; }
</style>
</head>
<body>
<div class="container">
    <h2>Restablecer contraseña</h2>

    <?php if(session()->getFlashdata('message')): 
        $msg = session()->getFlashdata('message'); ?>
        <div class="alert alert-<?= $msg['type'] ?> alert-dismissible fade show" role="alert" id="systemMessage">
            <?= $msg['text'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label>Nueva contraseña</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Confirmar contraseña</label>
            <input type="password" name="confirm_password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Actualizar contraseña</button>
    </form>

    <div class="mt-3 text-center">
        <a href="<?= base_url('login') ?>">Volver a login</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    setTimeout(() => {
        const alert = document.getElementById('systemMessage');
        if(alert){
            alert.classList.remove('show');
            alert.classList.add('hide');
        }
    }, 5000);
</script>
</body>
</html>
