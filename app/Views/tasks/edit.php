<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Editar tarea</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">

    <h2 id="task-title">Editar tarea</h2>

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
    <form method="post" action="/tasks/edit/<?= $task['id']; ?>" class="mb-3">
        <div class="mb-3">
            <label id="label-desc" for="description" class="form-label">Descripción:</label>
            <input type="text" name="description" id="description" class="form-control" value="<?= esc($task['description']); ?>" required>
        </div>
        <button type="submit" class="btn btn-primary" id="btn-update">Actualizar</button>
        <a href="/tasks" class="btn btn-secondary" id="btn-cancel">Cancelar</a>
    </form>

</div>

<script>
const translationsEdit = {
    es: { title: 'Editar tarea', labelDesc: 'Descripción:', btnUpdate: 'Actualizar', btnCancel: 'Cancelar' },
    en: { title: 'Edit task', labelDesc: 'Description:', btnUpdate: 'Update', btnCancel: 'Cancel' }
};
const langEdit = localStorage.getItem('lang') || 'es';
const tEdit = translationsEdit[langEdit] || translationsEdit.es;

document.getElementById('task-title').textContent = tEdit.title;
document.getElementById('label-desc').textContent = tEdit.labelDesc;
document.getElementById('btn-update').textContent = tEdit.btnUpdate;
document.getElementById('btn-cancel').textContent = tEdit.btnCancel;
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
