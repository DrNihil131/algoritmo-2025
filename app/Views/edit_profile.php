<!DOCTYPE html>
<html>
<head>
    <title>Editar perfil</title>
</head>
<body>
    <h2>Editar perfil</h2>

    <?php if (isset($validation)) echo $validation->listErrors(); ?>

    <form method="post" action="/edit-profile">
        <label>Nombre:</label><br>
        <input type="text" name="name" value="<?= esc($user['name']); ?>"><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?= esc($user['email']); ?>"><br>

        <label>Nueva contraseña (opcional):</label><br>
        <input type="password" name="password"><br><br>

        <button type="submit">Guardar cambios</button>
    </form>

    <a href="/profile">Cancelar</a>
</body>
</html>