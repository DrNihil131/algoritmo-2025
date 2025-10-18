<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Sistema Organizador de Tareas Escolares</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      background-color: #ffffff;
      font-family: 'Quicksand', sans-serif;
      color: #1f2937;
    }
    .navbar {
      box-shadow: 0 2px 5px rgba(0,0,0,.1);
    }
    .hero {
      min-height: 80vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 50px 20px;
    }
    .hero h1 {
      font-weight: 700;
      font-size: 3rem;
      margin-bottom: 20px;
      line-height: 1.2;
      border-radius: 12px;
    }
    .hero p {
      font-size: 1.25rem;
      margin-bottom: 30px;
      color: #4b5563;
      max-width: 700px;
      line-height: 1.6;
    }
    .btn-lg, .btn-sm {
      border-radius: 50px;
      font-weight: 600;
    }
    footer {
      background: #ffffff;
      box-shadow: 0 -2px 5px rgba(0,0,0,.05);
      padding: 20px 0;
      font-size: 0.9rem;
      color: #6b7280;
    }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/">Home</a>
    <div class="ms-auto d-flex align-items-center">
      <button id="btn-es" class="btn btn-outline-secondary btn-sm me-2">Español</button>
      <button id="btn-en" class="btn btn-outline-secondary btn-sm me-3">English</button>
      <a href="/login" class="btn btn-primary btn-sm me-2">Iniciar sesión</a>
      <a href="/register" class="btn btn-success btn-sm">Registrarse</a>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero container">
  <h1 id="hero-title">Bienvenido al Sistema Organizador de Tareas</h1>
  <p id="hero-lead">Optimice la gestión de actividades escolares, supervise entregas y fomente una comunicación efectiva entre docentes y estudiantes, todo en una plataforma profesional y moderna.</p>
</section>

<!-- FOOTER -->
<footer class="text-center">
  <div class="container">
    <span id="footer-text">Proyecto académico - Sistema organizador de tareas escolares</span>
  </div>
</footer>

<!-- SCRIPT PARA CAMBIAR IDIOMA -->
<script>
  const translations = {
    es: {
      title: 'Bienvenido al Sistema Organizador de Tareas',
      lead: 'Optimice la gestión de actividades escolares, supervise entregas y fomente una comunicación efectiva entre docentes y estudiantes, todo en una plataforma profesional y moderna.',
      login: 'Iniciar sesión',
      signup: 'Registrarse',
      footer: 'Proyecto académico - Sistema organizador de tareas escolares'
    },
    en: {
      title: 'Welcome to the School Task Organizer System',
      lead: 'Optimize the management of school activities, track submissions, and promote effective communication between teachers and students, all in a professional and modern platform.',
      login: 'Log in',
      signup: 'Sign up',
      footer: 'Academic Project - School Task Organizer System'
    }
  };

  function setLang(lang) {
    const t = translations[lang] || translations.es;
    document.getElementById('hero-title').textContent = t.title;
    document.getElementById('hero-lead').textContent = t.lead;
    document.getElementById('footer-text').textContent = t.footer;
    document.querySelector('a[href="/login"]').textContent = t.login;
    document.querySelector('a[href="/register"]').textContent = t.signup;
    localStorage.setItem('lang', lang);
  }

  document.getElementById('btn-es').addEventListener('click', () => setLang('es'));
  document.getElementById('btn-en').addEventListener('click', () => setLang('en'));

  const savedLang = localStorage.getItem('lang') || 'es';
  setLang(savedLang);
</script>

</body>
</html>