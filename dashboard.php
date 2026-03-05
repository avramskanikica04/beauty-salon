<?php 
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user'){
    header("Location: login.php");
    exit;
}

$conn = mysqli_connect("localhost", "root", "", "beauty_salon");
if (!$conn) die("Connection failed: " . mysqli_connect_error());
?>

<!DOCTYPE html>
<html lang="mk">
<head>
<meta charset="UTF-8">
<title>Резервација</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background:
        linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)),
        url('images/salon.jpg') no-repeat center center fixed;
    background-size:cover;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    color:white;
}

.container{
    background:rgba(255,255,255,0.1);
    backdrop-filter:blur(12px);
    padding:40px;
    border-radius:20px;
    width:480px;
    box-shadow:0 0 40px rgba(0,0,0,0.6);
    animation:fadeIn 0.8s ease-in-out;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

h2, h3{
    text-align:center;
}

select{
    width:100%;
    padding:10px;
    margin:15px 0;
    border-radius:10px;
    border:none;
}

button{
    width:100%;
    padding:10px;
    background:#c8a97e;
    border:none;
    border-radius:10px;
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#b8956a;
    transform:scale(1.05);
}

.logout{
    background:#444;
    margin-top:10px;
}

.logout:hover{
    background:#666;
}

.success{
    color:#90ee90;
    text-align:center;
    font-weight:bold;
}

.error{
    color:#ff7b7b;
    text-align:center;
    font-weight:bold;
}
</style>
</head>
<body>

<div class="container">

<h2>Добредојдовте 🌸</h2>
<h3>Резервација на третман</h3>

<form method="POST">
    <select name="tretment_id" required>
        <option value="">Избери третман</option>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM treatments");
        while($row = mysqli_fetch_assoc($res)) {
            echo "<option value='".$row['id']."'>".$row['name']."</option>";
        }
        ?>
    </select>
    <button type="submit" name="show_terms">Прикажи слободни термини</button>
</form>

<?php
if(isset($_POST['show_terms'])) {

    $tretment_id = mysqli_real_escape_string($conn, $_POST['tretment_id']);

    $query = "SELECT * FROM appointments 
              WHERE tretment_id='$tretment_id' 
              AND status='sloboden'
              ORDER BY appointment_datetime ASC";

    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0) {

        echo "<form method='POST'>";
        echo "<h3>Избери термин:</h3>";
        echo "<select name='appointment_id' required>";

        while($row = mysqli_fetch_assoc($result)) {

            $date = date("d M Y - H:i", strtotime($row['appointment_datetime']));

            echo "<option value='".$row['id']."'>".$date."</option>";
        }

        echo "</select>";
        echo "<button type='submit' name='reserve'>Резервирај</button>";
        echo "</form>";

    } else {
        echo "<p class='error'>Нема слободни термини.</p>";
    }
}

if(isset($_POST['reserve'])) {

    $appointment_id = mysqli_real_escape_string($conn, $_POST['appointment_id']);

    $check = mysqli_query($conn, "SELECT * FROM appointments 
                                  WHERE id='$appointment_id' 
                                  AND status='sloboden'");

    if(mysqli_num_rows($check) > 0) {

        mysqli_query($conn, "UPDATE appointments 
                             SET status='rezerviran' 
                             WHERE id='$appointment_id'");

        echo "<p class='success'>Успешно резервиран термин! 🎉</p>";

    } else {
        echo "<p class='error'>Терминот веќе е резервиран!</p>";
    }
}
?>

<form action="logout.php" method="POST">
    <button type="submit" class="logout">Одјави се</button>
</form>

</div>

</body>
</html>