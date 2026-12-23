<?php
require_once __DIR__ . "/dao/StudentDAO.php";
$studentDAO = new StudentDAO();
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $studentCode = trim($_POST["studentCode"] ?? "");
    $fullName = trim($_POST["fullName"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = $_POST["gender"] ?? "Nam";

    if ($studentCode === "" || $fullName === "") {
        $message = "Vui lòng nhập đầy đủ Mã sinh viên và Họ tên!";
    } else {
        $student = new Student($studentCode, $fullName, $phone, $gender);
        try {
            if ($studentDAO->insert($student)) {
                header("Location: student_index.php");
                exit;
            } else {
                $message = "Thêm sinh viên thất bại!";
            }
        } catch (Exception $e) {
            $message = "Lỗi: Mã sinh viên đã tồn tại hoặc dữ liệu không hợp lệ!";
        }
    }
}
require_once __DIR__ . "/includes/header.php";
?>
<div class="container my-5">
    <h2 class="mb-4">Thêm sinh viên</h2>
    <?php if ($message !== "") { ?>
        <div class="alert alert-danger"><?= $message ?></div>
    <?php } ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Mã sinh viên</label>
            <input type="text" name="studentCode" class="form-control" value="<?= htmlspecialchars($_POST['studentCode'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Họ và tên</label>
            <input type="text" name="fullName" class="form-control" value="<?= htmlspecialchars($_POST['fullName'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label class="form-label d-block">Giới tính</label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gender" value="Nam" <?= (($_POST['gender'] ?? 'Nam') === 'Nam') ? 'checked' : '' ?>>
                <label class="form-check-label">Nam</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gender" value="Nữ" <?= (($_POST['gender'] ?? '') === 'Nữ') ? 'checked' : '' ?>>
                <label class="form-check-label">Nữ</label>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Lưu</button>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
<?php
require_once __DIR__ . "/includes/footer.php";
?>
