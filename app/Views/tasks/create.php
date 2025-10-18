<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Nueva tarea</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">

    <h2 id="task-title">Crear nueva tarea</h2>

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

    <!-- FORMULARIO -->
    <form method="post" action="/tasks/create" class="mb-3">
        <div class="mb-3">
            <label id="label-desc" for="description" class="form-label">Descripción:</label>
            <input type="text" name="description" id="description" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success" id="btn-save">Guardar</button>
        <a href="/tasks" class="btn btn-secondary" id="btn-cancel">Volver</a>
    </form>

</div>

<script>
const translationsCreate = {
    es: { title: 'Crear nueva tarea', labelDesc: 'Descripción:', btnSave: 'Guardar', btnCancel: 'Volver' },
    en: { title: 'Create new task', labelDesc: 'Description:', btnSave: 'Save', btnCancel: 'Back' }
};
const langCreate = localStorage.getItem('lang') || 'es';
const tCreate = translationsCreate[langCreate] || translationsCreate.es;

document.getElementById('task-title').textContent = tCreate.title;
document.getElementById('label-desc').textContent = tCreate.labelDesc;
document.getElementById('btn-save').textContent = tCreate.btnSave;
document.getElementById('btn-cancel').textContent = tCreate.btnCancel;
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
