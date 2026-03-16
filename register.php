<?php
// Handle form submission
$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';

    // Simple validation
    if ($username && $email && $password) {
        // In real applications, hash the password and store in a database
        $message = "Registration successful!<br>Username: " . htmlspecialchars($username) . "<br>Email: " . htmlspecialchars($email);
    } else {
        $message = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuarios</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }
        nav {
            background: #333;
            border-bottom: 1px solid #020305;
            padding: 10px;
            text-align: center;
        }
        .register-container {
            width: 350px;
            margin: 60px auto;
            padding: 30px 25px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 18px;
        }
        label {
            display: block;
            font-size: 14px;
            margin-bottom: 10px;
            font-weight: bold;
        }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 8px 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
           
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: #fff;
            border: 1px solid #020305;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            justify-content: center;
        }
        .message {
            margin-bottom: 15px;
            color: #d8000c;
            text-align: center;
        }
        .success {
            color: #4F8A10;
        }
    </style>
     <nav>
        <a href="index.php" style="margin-right: 15px;">Inicio</a>
    </nav>
</head>
<body>
    <div class="register-container">
        <h2>Registro</h2>
        <?php if ($message): ?>
            <div class="message <?php echo strpos($message, 'successful') !== false ? 'success' : ''; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        <form method="post" action="">
            <label for="username">Usuario</label>
            <input type="text" name="username" id="username" placeholder="Ingrese Usuario" required>

            <label for="email">Email</label>
            <input type="email" name="email" id="email" placeholder="Ingrese Email" required>

            <label for="password">Contraseña</label>
            <input type="password" name="password" id="password" placeholder="Ingrese Contraseña" required>

            <button type="submit">Registro</button>
            <button type="button" onclick="window.location.href='login.php'">Login</button>
        </form>
    </div>
</body>
</html>