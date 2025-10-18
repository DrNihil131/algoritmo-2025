<!DOCTYPE html>
<html>
<head>
    <title>Editar usuario</title>
</head>
<body>
    <h2>Editar usuario</h2>

    <?php if (isset($validation)) echo $validation->listErrors(); ?>

    <form method="post" action="/users/edit/<?= $user['id']; ?>">
        <label>Nombre:</label><br>
        <input type="text" name="name" value="<?= esc($user['name']); ?>"><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?= esc($user['email']); ?>"><br>

        <label>Nueva contraseña (opcional):</label><br>
        <input type="password" name="password"><br>

        <label>¿Administrador?</label>
        <input type="checkbox" name="is_admin" value="1" <?= $user['is_admin'] ? 'checked' : ''; ?>><br><br>

        <button type="submit">Guardar cambios</button>
    </form>

    <a href="/users">Cancelar</a>
</body>
</html>