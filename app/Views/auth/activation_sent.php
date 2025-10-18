<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Activación de Cuenta</title>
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
  <h1 id="hero-title">Correo de activación enviado</h1>
  <p id="hero-lead">Revisa tu correo y sigue el enlace para activar tu cuenta.</p>
  <a href="/" class="btn btn-primary btn-lg mt-3" id="hero-home">Volver a Inicio</a>
</div>

<script>
  const translations = {
    es: {
      title: 'Correo de activación enviado',
      lead: 'Revisa tu correo y sigue el enlace para activar tu cuenta.',
      home: 'Volver a Inicio'
    },
    en: {
      title: 'Activation Email Sent',
      lead: 'Check your email and follow the link to activate your account.',
      home: 'Back to Home'
    }
  };

  const lang = localStorage.getItem('lang') || 'es';
  const t = translations[lang];
  document.getElementById('hero-title').textContent = t.title;
  document.getElementById('hero-lead').textContent = t.lead;
  document.getElementById('hero-home').textContent = t.home;
</script>

</body>
</html>
