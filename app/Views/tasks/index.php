<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Mis tareas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">

    <h2 id="tasks-title">Mis tareas</h2>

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

    <!-- NAVEGACIÓN -->
    <nav class="mb-3">
        <a href="/dashboard" class="btn btn-outline-secondary btn-sm me-2">Home</a>
        <a href="/tasks/create" class="btn btn-success btn-sm me-2" id="btn-new">Nueva tarea</a>
        <a href="/logout" class="btn btn-danger btn-sm">Cerrar sesión</a>
    </nav>

    <!-- LISTADO DE TAREAS -->
    <ul class="list-group">
        <?php if(!empty($tasks)): ?>
            <?php foreach ($tasks as $task): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <?= esc($task['description']); ?>
                    <span>
                        <a href="/tasks/edit/<?= $task['id']; ?>" class="btn btn-sm btn-primary">✏ Editar</a>
                        <a href="/tasks/delete/<?= $task['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar esta tarea?')">🗑 Eliminar</a>
                    </span>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li class="list-group-item">No tienes tareas registradas aún.</li>
        <?php endif; ?>
    </ul>
</div>

<script>
    // Traducción
    const translationsTasks = {
        es: { title: 'Mis tareas', btnNew: 'Nueva tarea', edit: '✏ Editar', delete: '🗑 Eliminar', empty: 'No tienes tareas registradas aún.' },
        en: { title: 'My tasks', btnNew: 'New task', edit: '✏ Edit', delete: '🗑 Delete', empty: 'You have no tasks yet.' }
    };
    const langTasks = localStorage.getItem('lang') || 'es';
    const tTasks = translationsTasks[langTasks] || translationsTasks.es;

    document.getElementById('tasks-title').textContent = tTasks.title;
    document.getElementById('btn-new').textContent = tTasks.btnNew;

    // Cambiar texto de los botones de cada tarea
    document.querySelectorAll('.list-group-item span a').forEach(btn => {
        if(btn.textContent.includes('✏')) btn.textContent = tTasks.edit;
        if(btn.textContent.includes('🗑')) btn.textContent = tTasks.delete;
    });

    // Cambiar mensaje si lista vacía
    const listItems = document.querySelectorAll('.list-group-item');
    if(listItems.length === 1 && listItems[0].textContent.includes('No tienes tareas')) {
        listItems[0].textContent = tTasks.empty;
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
