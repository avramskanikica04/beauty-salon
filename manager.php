<?php 
session_start();

$conn = mysqli_connect("localhost", "root", "", "beauty_salon");
if (!$conn) die("Connection failed");
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'manager'){
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="mk">
<head>
<meta charset="UTF-8">
<title>Менаџер Панел</title>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                    url('images/salon.jpg') no-repeat center center fixed;
        background-size: cover;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        min-height: 100vh;
        margin: 0;
        padding-top: 40px;
        color: white;
    }
    .container {
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        padding: 30px;
        border-radius: 20px;
        width: 450px;
        box-shadow: 0 0 30px rgba(0,0,0,0.5);
    }
    h2, h3 {
        text-align: center;
        margin-bottom: 20px;
    }
    form {
        margin-bottom: 25px;
        text-align: center;
    }
    select, input {
        width: 80%;
        padding: 10px;
        margin: 10px 0;
        border-radius: 10px;
        border: none;
    }
    button {
        padding: 10px 20px;
        border: none;
        border-radius: 10px;
        background: #c8a97e;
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
        text-align: center;
        font-weight: bold;
        margin-top: 10px;
        color: #90ee90;
    }
</style>
</head>
<body>
<div class="container">
<h2>Менаџер Панел</h2>
<h3>Ослободи термин</h3>
<form method="POST">
    <select name="free_id">
        <?php
        $res = mysqli_query($conn, "SELECT * FROM appointments WHERE status='rezerviran'");
        if(mysqli_num_rows($res) > 0){
            while($row = mysqli_fetch_assoc($res)){
                echo "<option value='".$row['id']."'>".$row['appointment_datetime']."</option>";
            }
        } else {
            echo "<option value=''>Нема резервирани термини</option>";
        }
        ?>
    </select>
    <button type="submit" name="free">Ослободи</button>
</form>

<?php
if(isset($_POST['free']) && !empty($_POST['free_id'])){
    $id = mysqli_real_escape_string($conn, $_POST['free_id']);
    mysqli_query($conn, "UPDATE appointments SET status='sloboden' WHERE id='$id'");
    echo "<p class='msg'>Терминот е ослободен!</p>";
}
?>

<hr>

<h3>Додај нов термин</h3>
<form method="POST">
    <select name="tretment_id" required>
        <?php
        $res2 = mysqli_query($conn, "SELECT * FROM treatments");
        while($row = mysqli_fetch_assoc($res2)){
            echo "<option value='".$row['id']."'>".$row['name']."</option>";
        }
        ?>
    </select>
    <input type="datetime-local" name="datetime" required>
    <button type="submit" name="add">Додај</button>
</form>

<?php
if(isset($_POST['add'])){
    $t = mysqli_real_escape_string($conn, $_POST['tretment_id']);
    $d = mysqli_real_escape_string($conn, $_POST['datetime']);
    mysqli_query($conn, "INSERT INTO appointments (tretment_id, appointment_datetime, status)
                        VALUES ('$t','$d','sloboden')");
    echo "<p class='msg'>Нов термин додаден!</p>";
}
?>
</div>
</body>
</html>