<?php 
session_start();
$conn = mysqli_connect("localhost", "root", "", "beauty_salon");
if (!$conn) die("Connection failed");

$error = "";

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $manager_code = trim($_POST['manager_code']); 
    $res = mysqli_query($conn, 
        "SELECT * FROM users 
         WHERE username='$username' 
         AND password='$password'"
    );

    if(mysqli_num_rows($res) == 1){
        $user = mysqli_fetch_assoc($res);
        $_SESSION['role'] = $user['role'];
        $_SESSION['username'] = $user['username'];

        if($user['role'] == 'manager'){
            if($manager_code == $user['manager_code']){
                header("Location: manager.php");
            } else {
                $error = "Погрешен менаџерски код!";
            }
        } else {
            header("Location: reserve.php");
        }
        exit;
    } else {
        $error = "Погрешни податоци!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Најава - Beauty Salon</title>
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
            background: rgba(255,255,255,0.9);
            padding:40px;
            border-radius:15px;
            width:300px;
            text-align:center;
            box-shadow:0 0 20px rgba(0,0,0,0.3);
        }

        h2{
            margin-bottom:20px;
        }

        input{
            width:100%;
            padding:10px;
            margin:10px 0;
            border-radius:8px;
            border:1px solid #ccc;
        }

        button{
            width:100%;
            padding:10px;
            background:#c8a97e;
            border:none;
            border-radius:8px;
            color:white;
            font-weight:bold;
            cursor:pointer;
        }

        button:hover{
            background:#b8956a;
        }

        .error{
            color:red;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Најава</h2>

    <?php if($error) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Корисничко име" required>
        <input type="password" name="password" placeholder="Лозинка" required>
        <input type="password" name="manager_code" placeholder="Код за менаџер (само ако си менаџер)">
        <button type="submit" name="login">Најави се</button>
    </form>
</div>

</body>
</html>