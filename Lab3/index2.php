<?php
require __DIR__ . "/includes/header.php";
require __DIR__ . "/classes/student.php";

$students = [
    new Student('SV001', 'Nguyễn Văn An', 'Nam', 2005, 8.5, 8.0, 9.0),
    new Student('SV002', 'Trần Thị Bình', 'Nữ', 2005, 9.0, 8.5, 8.5),
    new Student('SV003', 'Lê Hoàng Cường', 'Nam', 2004, 7.5, 7.0, 8.0),
    new Student('SV004', 'Phạm Minh Dung', 'Nữ', 2005, 8.0, 9.0, 8.5),
    new Student('SV005', 'Hoàng Quốc Đạt', 'Nam', 2004, 6.5, 7.5, 7.0),
    new Student('SV006', 'Vũ Thị Hà', 'Nữ', 2005, 9.5, 9.0, 9.5),
    new Student('SV007', 'Đặng Tuấn Kiệt', 'Nam', 2005, 7.0, 6.5, 7.5),
    new Student('SV008', 'Bùi Ngọc Lan', 'Nữ', 2004, 8.5, 8.5, 8.0),
    new Student('SV009', 'Đỗ Minh Quân', 'Nam', 2005, 7.5, 8.0, 8.5),
    new Student('SV010', 'Ngô Thanh Thảo', 'Nữ', 2005, 9.0, 8.5, 9.0),
];
?>

<main>
    <section class="container mt-5 mb-5">
        <h3 class="mb-3">Danh sách sinh viên</h3>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Mã SV</th>
                    <th>Họ tên</th>
                    <th>Giới tính</th>
                    <th>Năm sinh</th>
                    <th>Tuổi</th>
                    <th>HTML</th>
                    <th>CSS</th>
                    <th>PHP</th>
                    <th>Tổng điểm</th>
                    <th>Xếp loại</th>
                    <th>Học bổng</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($students as $student) {
                    $student->showInfo();
                }
                ?>
            </tbody>
        </table>
    </section>
</main>

<?php require __DIR__ . "/includes/footer.php" ?>