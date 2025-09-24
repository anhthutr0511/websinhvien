<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h2 class="mb-4">Danh sách Sinh viên</h2>

<form method="GET" action="" class="mb-3 d-flex">
    <input type="text" class="form-control me-2" name="search" placeholder="Nhập tên..." 
           value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
    <button type="submit" class="btn btn-primary">Tìm kiếm</button>
</form>

<a href="add.php" class="btn btn-success mb-3">+ Thêm sinh viên</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th><th>Họ tên</th><th>Email</th><th>Tuổi</th><th>Ngành học</th><th>Hành động</th>
        </tr>
    </thead>
    <tbody>
<?php
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "SELECT * FROM student WHERE name LIKE '%$search%' ORDER BY id ASC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['age']}</td>
            <td>{$row['major']}</td>
            <td>
                <a href='edit.php?id={$row['id']}' class='btn btn-warning btn-sm'>Sửa</a>
                <a href='delete.php?id={$row['id']}' onclick='return confirm(\"Bạn có chắc muốn xóa?\")' class='btn btn-danger btn-sm'>Xóa</a>
            </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='6' class='text-center'>Không có dữ liệu</td></tr>";
}
?>
    </tbody>
</table>

</body>
</html>
