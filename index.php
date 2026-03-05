<?php 
session_start(); 
require 'db.php'; 

$error = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first = trim($_POST['first_name']);
    $last = trim($_POST['last_name']);
    $age = trim($_POST['age']);
    $code = trim($_POST['manager_code']);

    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE first_name = ? AND last_name = ? AND age = ?"
    );
    $stmt->execute([$first, $last, $age]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {

        if ($user['role'] === 'manager') {
            if (!empty($code) && $code === $user['manager_code']) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = 'manager';
                $_SESSION['first_name'] = $user['first_name'];
                header("Location: manager.php");
                exit;
            } else {
                $error = "Погрешен менаџер код!";
            }
        } else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = 'user';
            $_SESSION['first_name'] = $user['first_name'];
            header("Location: dashboard.php");
            exit;
        }

    } else {
        $error = "Корисникот не постои!";
    }
}
?>

<!DOCTYPE html>
<html lang="mk">
<head>
<meta charset="UTF-8">
<title>Најава | Beauty Salon</title>
<style>
body{
    margin:0;
    font-family: Arial, sans-serif;
    background: url('images/salon.jpg') no-repeat center center fixed;
    background-size: cover;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.login-box{
    background: rgba(255,255,255,0.95);
    padding:40px;
    border-radius:15px;
    width:350px;
    box-shadow:0 0 25px rgba(0,0,0,0.4);
    text-align:center;
}

h2{
    margin-bottom:20px;
}

input{
    width:90%;
    padding:10px;
    margin:8px 0;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:14px;
}

button{
    width:95%;
    padding:10px;
    margin-top:15px;
    background:#c8a97e;
    border:none;
    border-radius:8px;
    color:white;
    font-weight:bold;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#b8956a;
}

.error{
    color:red;
    margin-bottom:10px;
}

.note{
    font-size:12px;
    color:#555;
}
</style>
</head>
<body>

<div class="login-box">
<h2>Најава во Beauty Salon</h2>

<?php if($error):?>
<p class="error"><?php echo $error; ?></p>
<?php endif; ?>

<form method="post">
<input type="text" name="first_name" placeholder="Име" required>
<input type="text" name="last_name" placeholder="Презиме" required>
<input type="number" name="age" placeholder="Возраст" required>
<input type="password" name="manager_code" placeholder="Код за менаџер (само ако си менаџер)">
<button type="submit">Најави се</button>
</form>
<p class="note">Ако немаш акаунт, <a href="register.php">регистрирај се тука</a>.</p>
</div>

</body>
</html>