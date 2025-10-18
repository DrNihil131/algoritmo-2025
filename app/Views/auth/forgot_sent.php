<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Enlace enviado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 id="fs-title">Enlace enviado</h2>
    <p id="fs-msg">Si el correo ingresado existe, recibirás un enlace para restablecer tu contraseña.</p>
    <a href="/login" class="btn btn-primary" id="fs-back">Volver al login</a>
</div>

<script>
const translationsFS = {
    es: { title: 'Enlace enviado', msg: 'Si el correo ingresado existe, recibirás un enlace para restablecer tu contraseña.', back: 'Volver al login' },
    en: { title: 'Link sent', msg: 'If the email exists, you will receive a link to reset your password.', back: 'Back to login' }
};
const langFS = localStorage.getItem('lang') || 'es';
const tFS = translationsFS[langFS] || translationsFS.es;

document.getElementById('fs-title').textContent = tFS.title;
document.getElementById('fs-msg').textContent = tFS.msg;
document.getElementById('fs-back').textContent = tFS.back;
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
