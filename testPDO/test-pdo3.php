
<?php
class Student
{
    public ?int $id = null;
    public string $studentCode;
    public string $fullName;
    public ?string $phone;
    public string $gender;
    public ?string $createdAt = null;

    public function __construct(
        string $studentCode,
        string $fullName,
        ?string $phone,
        string $gender
    ) {
        $this->studentCode = $studentCode;
        $this->fullName = $fullName;
        $this->phone = $phone;
        $this->gender = $gender;
    }
}

// Thông tin kết nối MySQL
$host = "localhost";
$dbname = "nguyenminhkhuong_mydb1";
$username = "root";
$password = "";

$students = [];
$keyword = trim($_GET["keyword"] ?? "");
$error = "";

try {
    // Kết nối PDO với MySQL
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Câu lệnh truy vấn
    if ($keyword != "") {
        $sql = "SELECT * FROM students
                WHERE fullname LIKE :keyword
                ORDER BY id DESC";

        $stmt = $conn->prepare($sql);

        // Truyền tham số Named Parameter
        $stmt->execute([
            ":keyword" => "%" . $keyword . "%"
        ]);
    } else {
        $sql = "SELECT * FROM students ORDER BY id DESC";
        $stmt = $conn->query($sql);
    }

    // Lấy dữ liệu
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Chuyển kết quả thành đối tượng Student
    foreach ($rows as $row) {
        $student = new Student(
            $row["studentcode"],
            $row["fullname"],
            $row["phone"],
            $row["gender"]
        );

        $student->id = $row["id"];
        $student->createdAt = $row["created_at"];

        $students[] = $student;
    }

} catch (PDOException $e) {
    $error = "Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}

// Hàm bảo vệ dữ liệu khi hiển thị
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tìm kiếm sinh viên</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>
<div class="container mt-5">

    <h2 class="text-center mb-4">QUẢN LÝ SINH VIÊN</h2>

    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-10">
            <input type="text"
                   name="keyword"
                   class="form-control"
                   placeholder="Nhập họ tên sinh viên cần tìm..."
                   value="<?= e($keyword) ?>">
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">
                Tìm kiếm
            </button>
        </div>
    </form>

    <?php if ($error != ""): ?>
        <div class="alert alert-danger">
            <?= e($error) ?>
        </div>
    <?php else: ?>

        <p>Tìm thấy <?= count($students) ?> sinh viên.</p>

        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>STT</th>
                    <th>Mã sinh viên</th>
                    <th>Họ và tên</th>
                    <th>Điện thoại</th>
                    <th>Giới tính</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($students) > 0): ?>
                    <?php foreach ($students as $key => $student): ?>
                        <tr>
                            <td><?= $key + 1 ?></td>
                            <td><?= e($student->studentCode) ?></td>
                            <td><?= e($student->fullName) ?></td>
                            <td><?= e($student->phone) ?></td>
                            <td><?= e($student->gender) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">
                            Không tìm thấy sinh viên!
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    <?php endif; ?>

</div>
</body>
</html>
$sql = "SELECT * FROM students WHERE fullname LIKE :keyword";
$stmt = $conn->prepare($sql);
$stmt->execute([
    "keyword" => "%" . $keyword . "%"
]);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
<h2>QUẢN LÝ SINH VIÊN</h2>

<p>Tìm thấy <?= count($students) ?> sinh viên.</p>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>STT</th>
            <th>Mã sinh viên</th>
            <th>Họ và tên</th>
            <th>Điện thoại</th>
            <th>Giới tính</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($students as $index => $student): ?>
            <tr>
                <td><?= htmlspecialchars($student->studentCode) ?></td>
                <td><?= htmlspecialchars($student->fullName) ?></td>
                <td><?= htmlspecialchars($student->phone) ?></td>
                <td><?= htmlspecialchars($student->gender) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>