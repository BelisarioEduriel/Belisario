<?php
session_start();


if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [];
}

// 2. Handle adding a new task
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['task_name'])) {
    $new_task = trim($_POST['task_name']);
    if (!empty($new_task)) {
        $_SESSION['tasks'][] = $new_task;
    }
}


if (isset($_GET['delete'])) {
    $index = $_GET['delete'];
    if (isset($_SESSION['tasks'][$index])) {
        unset($_SESSION['tasks'][$index]);
      
        $_SESSION['tasks'] = array_values($_SESSION['tasks']);
    }
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Todo list Simple</title>
    <nav>
        <a href="index.php" style="margin-right: 15px;">Inicio</a>
        <a href="register.php">Register</a>
    </nav>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f4f9; display: flex; justify-content: center; padding-top: 50px; }
        .todo-card { background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 350px; }
        h2 { text-align: center; color: #333; }
        
        .input-group { display: flex; gap: 10px; margin-bottom: 20px; }
        input[type="text"] { flex-grow: 1; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #5c67f2; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; }
        button:hover { background: linear-gradient(to right, #1719be, #650ea0); }

        ul { list-style: none; padding: 0; }
        li { background: #8e7caf; border-bottom: 1px solid #d6e8eb; padding: 10px; display: flex; justify-content: space-between; align-items: center; }
        li:last-child { border-bottom: none; }
        .delete-link { color: #a71313; text-decoration: none; font-weight: 14px; font-size: 14px; }
    </style>
    

</head>
<body>

<div class="todo-card">
    <h1 style="margin: auto; justify-content: center;">Tareas a Realizar</h1>

    <form method="POST" action="index.php" class="input-group">
        <input type="text" name="task_name" placeholder="Que Necesitas Hacer?" required>
        <button type="submit">Subir</button>
    </form>

    <ul>
        <?php if (empty($_SESSION['tasks'])): ?>
            <p style="text-align: center; color: #888;">Ninguna Tarea por Realizar!</p>
        <?php else: ?>
            <?php foreach ($_SESSION['tasks'] as $index => $task): ?>
                <li>
                    <?= htmlspecialchars($task) ?>
                    <a href="index.php?delete=<?= $index ?>" class="delete-link">✕</a>
                </li>
            <?php endforeach; ?>
        <?php endif; ?>
    </ul>
</div>

</body>
</html>