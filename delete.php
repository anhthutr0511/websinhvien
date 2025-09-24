<?php include 'config.php'; ?>
<?php
$id = $_GET['id'];
$sql = "DELETE FROM student WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
    exit();
} else {
    echo "<div class='alert alert-danger'>Lỗi: " . $conn->error . "</div>";
}
?>
