
<?php
$database = __DIR__ . "/data/student_db.sqlite";

try {
    $conn = new PDO("sqlite:$database");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Tạo bảng students
    $sql = "CREATE TABLE IF NOT EXISTS students (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        studentcode TEXT NOT NULL UNIQUE,
        fullname TEXT NOT NULL,
        phone TEXT,
        gender TEXT NOT NULL,
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )";

    $conn->exec($sql);

    // Thêm 5 sinh viên nếu bảng chưa có dữ liệu
    $check = $conn->query("SELECT COUNT(*) FROM students");
    $count = $check->fetchColumn();

    if ($count == 0) {
        $sql = "INSERT INTO students (studentcode, fullname, phone, gender)
        VALUES
        ('SV001', 'Nguyễn Văn An', '0901234561', 'Nam'),
        ('SV002', 'Trần Thị Bình', '0901234562', 'Nữ'),
        ('SV003', 'Lê Văn Minh', '0901234563', 'Nam'),
        ('SV004', 'Phạm Thị Lan', '0901234564', 'Nữ'),
        ('SV005', 'Hoàng Văn Nam', '0901234565', 'Nam')";

        $conn->exec($sql);
    }

    echo "Kết nối SQLite thành công!<br>";

    // Truy vấn dữ liệu
    $stmt = $conn->query("SELECT * FROM students");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<pre>";
    print_r($students);
    echo "</pre>";

} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}
?>
