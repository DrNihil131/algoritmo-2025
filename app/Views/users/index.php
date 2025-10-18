<!DOCTYPE html>
<html>
<head>
    <title>Gestión de usuarios</title>
</head>
<body>
    <h2>Gestión de usuarios</h2>

    <?php if (session()->getFlashdata('success')): ?>
        <p style="color:green;"><?= session()->getFlashdata('success'); ?></p>
    <?php endif; ?>

    <nav>
        <a href="/dashboard">Home</a> |
        <a href="/users/create">Nuevo usuario</a> |
        <a href="/logout">Cerrar sesión</a>
    </nav>

    <table border="1" cellpadding="5">
        <tr>
            <th>Nombre</th>
            <th>Email</th>
            <th>Administrador</th>
            <th>Activo</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= esc($u['name']); ?></td>
            <td><?= esc($u['email']); ?></td>
            <td><?= $u['is_admin'] ? 'Sí' : 'No'; ?></td>
            <td><?= $u['active'] ? 'Sí' : 'No'; ?></td>
            <td>
                <a href="/users/edit/<?= $u['id']; ?>">✏ Editar</a>
                <a href="/users/delete/<?= $u['id']; ?>" onclick="return confirm('¿Eliminar este usuario?')">🗑 Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <?php if (empty($users)): ?>
        <p>No hay usuarios registrados.</p>
    <?php endif; ?>
</body>
</html>