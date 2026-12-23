<?php require __DIR__ . "/includes/header.php" ?>

<?php
if (isset($_GET['fullname'])) {
    $fullname = $_GET['fullname'] ?? '';
    $age = $_GET['age'] ?? '';
    $email = $_GET['email'] ?? '';
    $gender = $_GET['gender'] ?? '';
    $mclass = $_GET['mclass'] ?? '';
    $genderText = ($gender == "1") ? "Nam" : (($gender == "2") ? "Nữ" : "Khác");
}
?>

<main>
    <section class="mt-5 mb-5 shadow p-3 mx-auto" style="max-width: 500px;">
        <h2>Thông tin sinh viên</h2>
        <form action="form-get.php" method="get">
            <div class="mb-3">
                <label for="fullname">Họ và tên</label>
                <input type="text" class="form-control"
                    id="fullname" name="fullname" required placeholder="Nhập họ tên">
            </div>
            <div class="mb-3">
                <label for="age">Tuổi</label>
                <input type="number" class="form-control"
                    id="age" name="age" required placeholder="Nhập tuổi">
            </div>
            <div class="mb-3">
                <label for="email">Email</label>
                <input type="email" class="form-control"
                    id="email" name="email" required placeholder="Nhập email">
            </div>
            <div class="mb-3">
                <label class="form-label d-block">Giới tính</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="male" value="1" checked>
                    <label class="form-check-label" for="male">Nam</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="female" value="2">
                    <label class="form-check-label" for="female">Nữ</label>
                </div>
            </div>
            <div class="mb-3">
                <label for="mclass" class="form-label">Lớp</label>
                <select class="form-select" id="mclass" name="mclass" required>
                    <option value="" selected disabled>-- Chọn lớp --</option>
                    <option value="CCQ2511C">CCQ2511C</option>
                    <option value="CCQ2511D">CCQ2511D</option>
                </select>
            </div>
            <div class="d-flex justify-content-center gap-3">
                <button type="submit" class="btn btn-primary">
                    Gửi
                </button>
                <button type="reset" class="btn btn-secondary">
                    Làm lại
                </button>
            </div>
        </form>
    </section>
</main>

<?php if (isset($_GET['fullname'])): ?>
    <div class="card mt-4">
        <div class="card-header bg-primary text-white">
            Thông tin đã nhập
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>Họ và tên</th>
                    <td><?= htmlspecialchars($fullname) ?></td>
                </tr>
                <tr>
                    <th>Tuổi</th>
                    <td><?= htmlspecialchars($age) ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?= htmlspecialchars($email) ?></td>
                </tr>
                <tr>
                    <th>Giới tính</th>
                    <td><?= htmlspecialchars($genderText) ?></td>
                </tr>
                <tr>
                    <th>Lớp</th>
                    <td><?= htmlspecialchars($mclass) ?></td>
                </tr>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require __DIR__ . "/includes/footer.php" ?>