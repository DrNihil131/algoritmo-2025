<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard - Sistema de Tareas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #ffffff; font-family: 'Arial', cursive; }
    .navbar { box-shadow: 0 2px 5px rgba(0,0,0,.1); }
    .hero { min-height: 70vh; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; }
    h1 { font-weight: 700; margin-bottom: 1rem; }
    .btn-lg { padding: .7rem 2rem; font-size: 1.1rem; border-radius: 1rem; }
    .alert { border-radius: 1rem; font-family: 'Arial', cursive; }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/dashboard" id="nav-home">Home</a>
    <div class="ms-auto d-flex align-items-center">
      <span class="me-3" id="nav-hello">Hello, <?= session()->get('name') ?></span>
      <a href="/profile" class="btn btn-outline-secondary btn-sm me-2" id="nav-profile">Profile</a>
      <a href="/logout" class="btn btn-outline-danger btn-sm" id="nav-logout">Logout</a>
    </div>
  </div>
</nav>

<!-- HERO / CONTENIDO PRINCIPAL -->
<div class="container hero">
  <?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success w-75" role="alert">
      <?= session()->getFlashdata('success') ?>
    </div>
  <?php endif; ?>

  <h1 id="hero-title">Bienvenido al Sistema Organizador de Tareas</h1>
  <p id="hero-lead" class="lead text-muted">Gestiona tus tareas, controla entregas y mejora la comunicación entre docentes y estudiantes.</p>

  <div class="mt-3">
    <a href="/tasks" class="btn btn-primary btn-lg me-3" id="hero-tasks">Ver Tareas</a>
    <a href="/users" class="btn btn-success btn-lg" id="hero-users">Usuarios</a>
  </div>
</div>

<!-- FOOTER -->
<footer class="text-center py-4 mt-5 bg-white border-top">
  <div class="container">
    <span class="text-muted" id="footer-text">Proyecto académico - Sistema organizador de tareas escolares</span>
  </div>
</footer>

<!-- SCRIPT PARA CAMBIAR IDIOMA -->
<script>
  const translations = {
    es: {
      navHome: 'Home',
      navHello: 'Hola, <?= session()->get('name') ?>',
      navProfile: 'Perfil',
      navLogout: 'Cerrar Sesión',
      heroTitle: 'Bienvenido al Sistema Organizador de Tareas',
      heroLead: 'Gestiona tus tareas, controla entregas y mejora la comunicación entre docentes y estudiantes.',
      heroTasks: 'Ver Tareas',
      heroUsers: 'Usuarios',
      footer: 'Proyecto académico - Sistema organizador de tareas escolares'
    },
    en: {
      navHome: 'Home',
      navHello: 'Hello, <?= session()->get('name') ?>',
      navProfile: 'Profile',
      navLogout: 'Logout',
      heroTitle: 'Welcome to the School Task Organizer System',
      heroLead: 'Manage your tasks, track submissions, and improve teacher-student communication.',
      heroTasks: 'View Tasks',
      heroUsers: 'Users',
      footer: 'Academic Project - School Task Organizer System'
    }
  };

  function setLang(lang) {
    const t = translations[lang] || translations.es;
    document.getElementById('nav-home').textContent = t.navHome;
    document.getElementById('nav-hello').textContent = t.navHello;
    document.getElementById('nav-profile').textContent = t.navProfile;
    document.getElementById('nav-logout').textContent = t.navLogout;
    document.getElementById('hero-title').textContent = t.heroTitle;
    document.getElementById('hero-lead').textContent = t.heroLead;
    document.getElementById('hero-tasks').textContent = t.heroTasks;
    document.getElementById('hero-users').textContent = t.heroUsers;
    document.getElementById('footer-text').textContent = t.footer;
  }

  const savedLang = localStorage.getItem('lang') || 'es';
  setLang(savedLang);
</script>

</body>
</html>
