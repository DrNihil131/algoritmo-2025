<!DOCTYPE html>
<html>
<head>
    <title>Nuevo usuario</title>
</head>
<body>
    <h2>Crear nuevo usuario</h2>

    <?php if (isset($validation)) echo $validation->listErrors(); ?>

    <form method="post" action="/users/create">
        <label>Nombre:</label><br>
        <input type="text" name="name"><br>

        <label>Email:</label><br>
        <input type="email" name="email"><br>

        <label>Contraseña:</label><br>
        <input type="password" name="password"><br>

        <label>Confirmar contraseña:</label><br>
        <input type="password" name="confirm_password"><br>

        <label>¿Administrador?</label>
        <input type="checkbox" name="is_admin" value="1"><br><br>

        <button type="submit">Guardar</button>
    </form>

    <a href="/users">Cancelar</a>
</body>
</html>