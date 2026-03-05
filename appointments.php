<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$treatment_id = $_GET['treatment_id'];

if (isset($_GET['reserve'])) {
    $id = $_GET['reserve'];

    $stmt = $pdo->prepare(
        "UPDATE appointments 
         SET status='зает', user_id=? 
         WHERE id=? AND status='слободен'"
    );
    $stmt->execute([$_SESSION['user_id'], $id]);
}

$terms = $pdo->prepare(
    "SELECT * FROM appointments 
     WHERE treatment_id=?"
);
$terms->execute([$treatment_id]);
?>

<h2>Слободни термини</h2>

<ul>
<?php foreach ($terms as $t): ?>
    <li>
        <?php echo $t['appointment_datetime']; ?> –
        <?php echo $t['status']; ?>

        <?php if ($t['status'] == 'слободен'): ?>
            <a href="?treatment_id=<?php echo $treatment_id; ?>&reserve=<?php echo $t['id']; ?>">
                Резервирај
            </a>
        <?php endif; ?>
    </li>
<?php endforeach; ?>
</ul>

<a href="dashboard.php">Назад</a>