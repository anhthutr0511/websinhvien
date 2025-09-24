<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h2 class="mb-4">Thêm Sinh viên</h2>
<form method="POST" class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Họ tên</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Tuổi</label>
        <input type="number" name="age" class="form-control">
    </div>
    <div class="col-md-8">
        <label class="form-label">Ngành học</label>
        <input type="text" name="major" class="form-control">
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-success">Thêm</button>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </div>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $age   = $_POST['age'];
    $major = $_POST['major'];

    $sql = "INSERT INTO student (name, email, age, major) VALUES ('$name','$email','$age','$major')";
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
