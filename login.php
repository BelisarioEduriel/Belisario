<?php
session_start();
?>
<html>
<head>
    <title>Inicio de Sesion</title>
</head>
<body>
     <nav>
        <a href="index.php" style="margin-right: 15px;">Inicio</a>
    </nav>
    <style>
        h2 {
            text-align: center;
            color: #000000;
        }
        form {
            max-width: 300px;
            margin: 40px auto;
            padding: 30px;
            background: #13138f;
            border-radius: 10px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #ffffff;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: linear-gradient(to right, #1719be, #650ea0);
            color: #ffffff;
            border: 2px solid #020305;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
    </style>
    <h2>Inicio de Sesion</h2>
    <form method="post" action="">
        <label for="username">Usuario</label>
        <input type="text" name="username" id="username" placeholder="Ingrese Usuario" required>

        <label for="password">Contraseña</label>
        <input type="password" name="password" id="password" placeholder="Ingrese Contraseña" required>

        <button type="submit">Inicio</button>
    </form>
</body>
</html>