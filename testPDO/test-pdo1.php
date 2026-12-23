```php
<?php
$host = "localhost";
$port = 3306;
$database = "nguyenminhkhuong_mydb1";
$username = "root";
$password = "";

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";

    $conn = new PDO($dsn, $username, $password);

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Kết nối MySQL thành công!";

} catch (PDOException $e) {
    echo "Kết nối thất bại: " . $e->getMessage();
}
?>
```

<?php
$host = "localhost";
$port = 3306;
$database = "nguyenminhkhuong_mydb1";
$username = "root";
$password = "";

$conn = null;
$stmt = null;

try {
    // Kết nối cơ sở dữ liệu
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";

    $conn = new PDO($dsn, $username, $password);

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Kết nối MySQL thành công!";

    // Thực hiện truy vấn dữ liệu
    $sql = "SELECT * FROM students";

    $stmt = $conn->query($sql);

    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Hiển thị danh sách sinh viên
    echo "<pre>";
    print_r($students);
    echo "</pre>";

} catch (PDOException $e) {

    echo "Lỗi: " . $e->getMessage();

} finally {

    // Giải phóng Statement và đóng kết nối
    $stmt = null;
    $conn = null;
}
?>
