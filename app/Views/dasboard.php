<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { font-family: 'Quicksand', sans-serif; background-color: #f9fafb; }
    .alert { position: fixed; top: 80px; right: 20px; z-index: 9999; min-width: 250px; }
  </style>
</head>
<body>

<div class="container mt-5">
  <h2 id="dashboard-title">Hola, <?= session()->get('name') ?> 👋</h2>
  <p id="dashboard-welcome">Bienvenido al sistema de tareas.</p>

  <!-- ALERTA DEL SISTEMA -->
  <?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?= session()->getFlashdata('success') ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>
  <?php if(session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <?= session()->getFlashdata('error') ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <!-- CONTENIDO DEL DASHBOARD -->
  <div class="row mt-4">
    <div class="col-md-4">
      <a href="/tasks" class="btn btn-primary w-100 mb-2" id="btn-tasks">Mis tareas</a>
    </div>
    <div class="col-md-4">
      <a href="/profile" class="btn btn-secondary w-100 mb-2" id="btn-profile">Mi perfil</a>
    </div>
    <?php if(session()->get('is_admin')): ?>
    <div class="col-md-4">
      <a href="/users" class="btn btn-success w-100 mb-2" id="btn-users">Usuarios</a>
    </div>
    <?php endif; ?>
  </div>
</div>

<script>
  const translations = {
    es: { title: 'Hola, <?= session()->get("name") ?> 👋', welcome: 'Bienvenido al sistema de tareas.', btnTasks: 'Mis tareas', btnProfile: 'Mi perfil', btnUsers: 'Usuarios' },
    en: { title: 'Hello, <?= session()->get("name") ?> 👋', welcome: 'Welcome to the task system.', btnTasks: 'My tasks', btnProfile: 'My profile', btnUsers: 'Users' }
  };
  const lang = localStorage.getItem('lang') || 'es';
  const t = translations[lang] || translations.es;
  document.getElementById('dashboard-title').textContent = t.title;
  document.getElementById('dashboard-welcome').textContent = t.welcome;
  document.getElementById('btn-tasks').textContent = t.btnTasks;
  document.getElementById('btn-profile').textContent = t.btnProfile;
  if(document.getElementById('btn-users')) document.getElementById('btn-users').textContent = t.btnUsers;
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
