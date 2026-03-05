<?php 
require 'db.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first = $_POST['first_name'];
    $last  = $_POST['last_name'];
    $age   = $_POST['age'];
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare(
        "INSERT INTO users (first_name, last_name, age, password) 
         VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$first, $last, $age, $pass]);

    $msg = "Успешна регистрација ✅";
}
?>

<!DOCTYPE html>
<html lang="mk">
<head>
<meta charset="UTF-8">
<title>Регистрација</title>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                    url('images/salon.jpg') no-repeat center center fixed;
        background-size: cover;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        color: #fff;
        margin: 0;
    }
    .container {
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        padding: 40px;
        border-radius: 20px;
        width: 400px;
        box-shadow: 0 0 30px rgba(0,0,0,0.5);
        text-align: center;
    }
    h2 {
        margin-bottom: 20px;
    }
    form input {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border-radius: 10px;
        border: none;
    }
    button {
        width: 100%;
        padding: 10px;
        background: #c8a97e;
        border: none;
        border-radius: 10px;
        color: white;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }
    button:hover {
        background: #b8956a;
        transform: scale(1.03);
    }
    .msg {
        margin-top: 15px;
        color: #90ee90;
        font-weight: bold;
    }
    a {
        display: inline-block;
        margin-top: 10px;
        color: #fff;
        text-decoration: underline;
    }
    a:hover {
        color: #c8a97e;
    }
</style>
</head>
<body>
<div class="container">
    <h2>Регистрација</h2>
    <form method="post">
        <input type="text" name="first_name" placeholder="Име" required>
        <input type="text" name="last_name" placeholder="Презиме" required>
        <input type="number" name="age" placeholder="Возраст" required>
        <input type="password" name="password" placeholder="Лозинка" required>
        <button type="submit">Регистрирај се</button>
    </form>

    <?php if($msg): ?>
        <p class="msg"><?php echo $msg; ?></p>
    <?php endif; ?>

    <a href="index.php">Назад на login</a>
</div>
</body>
</html>