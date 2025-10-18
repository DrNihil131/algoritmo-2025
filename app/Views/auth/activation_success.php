<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Cuenta Activada</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #ffffff; font-family: 'Arial', cursive; }
    .hero { min-height: 70vh; display: flex; align-items: center; justify-content: center; flex-direction: column; text-align: center; }
    h1 { font-weight: 700; }
    .btn-lg { padding: .7rem 2rem; font-size: 1.1rem; }
  </style>
</head>
<body>

<div class="container hero">
  <h1 id="hero-title">Cuenta Activada</h1>
  <p id="hero-lead">Tu cuenta ha sido activada correctamente. Ahora puedes iniciar sesión.</p>
  <a href="/login" class="btn btn-success btn-lg mt-3" id="hero-login">Iniciar Sesión</a>
</div>

<script>
  const translations = {
    es: {
      title: 'Cuenta Activada',
      lead: 'Tu cuenta ha sido activada correctamente. Ahora puedes iniciar sesión.',
      login: 'Iniciar Sesión'
    },
    en: {
      title: 'Account Activated',
      lead: 'Your account has been successfully activated. You can now log in.',
      login: 'Log In'
    }
  };

  const lang = localStorage.getItem('lang') || 'es';
  const t = translations[lang];
  document.getElementById('hero-title').textContent = t.title;
  document.getElementById('hero-lead').textContent = t.lead;
  document.getElementById('hero-login').textContent = t.login;
</script>

</body>
</html>
