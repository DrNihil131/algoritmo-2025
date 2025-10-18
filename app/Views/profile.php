<div class="container mt-5">
  <h2 id="profile-title">Mi perfil</h2>

  <!-- ALERTAS -->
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

  <div class="card p-3">
    <p><strong>Nombre:</strong> <?= session()->get('name') ?></p>
    <p><strong>Correo:</strong> <?= session()->get('email') ?></p>
    <a href="/edit-profile" class="btn btn-primary mt-2" id="btn-edit">Editar perfil</a>
  </div>
</div>

<script>
  const translationsProfile = {
    es: { title: 'Mi perfil', btnEdit: 'Editar perfil' },
    en: { title: 'My profile', btnEdit: 'Edit profile' }
  };
  const langProfile = localStorage.getItem('lang') || 'es';
  const tProfile = translationsProfile[langProfile] || translationsProfile.es;
  document.getElementById('profile-title').textContent = tProfile.title;
  document.getElementById('btn-edit').textContent = tProfile.btnEdit;
</script>
