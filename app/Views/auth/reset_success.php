<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Contraseña restablecida</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #ffffff; font-family: 'Arial Rounded MT Bold', sans-serif; }
    .container { max-width: 400px; margin-top: 100px; text-align: center; }
    .btn-primary { width: 100%; }
  </style>
</head>
<body>

<div class="container">
  <h2 id="title">¡Contraseña restablecida!</h2>
  <p id="message">Tu contraseña ha sido actualizada correctamente.</p>
  <a href="<?= base_url('login') ?>" class="btn btn-primary" id="btn-login">Iniciar sesión</a>
</div>

<script>
const translations = {
  es: { title: '¡Contraseña restablecida!', message: 'Tu contraseña ha sido actualizada correctamente.', 'btn-login': 'Iniciar sesión' },
  en: { title: 'Password reset!', message: 'Your password has been successfully updated.', 'btn-login': 'Log in' }
};

const savedLang = localStorage.getItem('lang') || 'es';
const t = translations[savedLang] || translations.es;

document.getElementById('title').textContent = t.title;
document.getElementById('message').textContent = t.message;
document.getElementById('btn-login').textContent = t['btn-login'];
</script>

</body>
</html>
