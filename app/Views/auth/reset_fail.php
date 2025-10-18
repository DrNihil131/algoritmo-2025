<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Error de enlace</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { font-family: 'Arial Rounded MT Bold', sans-serif; background-color: #f8f9fa; }
    .container { max-width: 400px; margin-top: 100px; text-align: center; }
    .btn-primary { width: 100%; margin-top: 20px; }
  </style>
</head>
<body>
<div class="container">
  <h2>Enlace inválido o expirado</h2>
  <p>El enlace para restablecer tu contraseña no es válido o ya expiró.</p>
  <a href="<?= base_url('forgot-password') ?>" class="btn btn-primary">Solicitar nuevo enlace</a>
</div>
</body>
</html>
