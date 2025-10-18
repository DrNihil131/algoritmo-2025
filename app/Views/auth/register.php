<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registrarse</title>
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
  <h2 id="title">Registrarse</h2>

  <!-- Mensajes del sistema -->
  <?php if(session()->getFlashdata('message')): 
    $msg = session()->getFlashdata('message'); ?>
    <div class="alert alert-<?= $msg['type'] ?> alert-dismissible fade show" role="alert" id="systemMessage">
        <?= $msg['text'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <?php if(isset($validation)) echo "<div class='alert alert-danger'>".$validation->listErrors()."</div>"; ?>

  <form method="post" action="<?= base_url('register') ?>">
    <div class="mb-3">
      <label for="name" id="label-name">Nombre</label>
      <input type="text" name="name" id="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label for="email" id="label-email">Correo electrónico</label>
      <input type="email" name="email" id="email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label for="password" id="label-password">Contraseña</label>
      <input type="password" name="password" id="password" class="form-control" required>
    </div>
    <div class="mb-3">
      <label for="confirm_password" id="label-confirm">Repetir contraseña</label>
      <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success" id="btn-register">Registrarse</button>
  </form>

  <div class="mt-3 text-center">
      <a href="<?= base_url('login') ?>" id="link-login">Iniciar sesión</a>
  </div>
</div>

<script>
const translations = {
  es: {
    title: 'Registrarse',
    'label-name': 'Nombre',
    'label-email': 'Correo electrónico',
    'label-password': 'Contraseña',
    'label-confirm': 'Repetir contraseña',
    'btn-register': 'Registrarse',
    'link-login': 'Iniciar sesión'
  },
  en: {
    title: 'Sign up',
    'label-name': 'Name',
    'label-email': 'Email',
    'label-password': 'Password',
    'label-confirm': 'Repeat Password',
    'btn-register': 'Sign up',
    'link-login': 'Log in'
  }
};

const savedLang = localStorage.getItem('lang') || 'es';
const t = translations[savedLang] || translations.es;

document.getElementById('title').textContent = t.title;
document.getElementById('label-name').textContent = t['label-name'];
document.getElementById('label-email').textContent = t['label-email'];
document.getElementById('label-password').textContent = t['label-password'];
document.getElementById('label-confirm').textContent = t['label-confirm'];
document.getElementById('btn-register').textContent = t['btn-register'];
document.getElementById('link-login').textContent = t['link-login'];

// Ocultar mensaje automáticamente después de 5 segundos
setTimeout(() => {
    const alert = document.getElementById('systemMessage');
    if(alert){
        alert.classList.remove('show');
        alert.classList.add('hide');
    }
}, 5000);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
