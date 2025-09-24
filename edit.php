<?php include 'config.php'; ?>
<?php
$id = $_GET['id'];
$sql = "SELECT * FROM student WHERE id=$id";
$result = $conn->query($sql);
$student = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h2 class="mb-4">Sửa Sinh viên</h2>
<form method="POST" class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Họ tên</label>
        <input type="text" name="name" class="form-control" value="<?= $student['name'] ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= $student['email'] ?>">
    </div>
    <div class="col-md-4">
        <label class="form-label">Tuổi</label>
        <input type="number" name="age" class="form-control" value="<?= $student['age'] ?>">
    </div>
    <div class="col-md-8">
        <label class="form-label">Ngành học</label>
        <input type="text" name="major" class="form-control" value="<?= $student['major'] ?>">
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-warning">Cập nhật</button>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </div>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $age   = $_POST['age'];
    $major = $_POST['major'];

    $sql = "UPDATE student SET name='$name', email='$email', age='$age', major='$major' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "<div class='alert alert-danger mt-3'>Lỗi: " . $conn->error . "</div>";
    }
}
?>
</body>
</html>
