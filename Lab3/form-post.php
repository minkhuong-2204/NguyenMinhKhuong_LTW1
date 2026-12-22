<?php require __DIR__ . "/includes/header.php" ?>

<?php
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $age = $_POST['age'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $genderText = ($gender == "1") ? "Nam" : (($gender == "2") ? "Nữ" : "Khác");
    $mclass = $_POST['mclass'] ?? '';
    // Kiểm tra
    if (empty($fullname)) {
        $errors['fullname'] = "Họ và tên không được để trống.";
    } elseif (mb_strlen($fullname) < 5) {
        $errors['fullname'] = "Họ và tên phải có ít nhất 5 ký tự.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Email không hợp lệ.";
    }

    if (!filter_var($age, FILTER_VALIDATE_INT) || $age < 18 || $age > 60) {
        $errors['age'] = "Tuổi phải là số nguyên từ 18 đến 60.";
    }

    $validGenders = ['1', '2'];
    if (empty($gender) || !in_array($gender, $validGenders, true)) {
        $errors['gender'] = "Vui lòng chọn giới tính hợp lệ.";
    }

    $validClasses = ['CCQ2511C', 'CCQ2511D'];
    if (empty($mclass) || !in_array($mclass, $validClasses, true)) {
        $errors['mclass'] = "Vui lòng chọn lớp hợp lệ.";
    }
}
?>

<main>
    <section class="mt-5 mb-5 shadow p-3 mx-auto" style="max-width: 500px;">
        <h2>Thông tin sinh viên</h2>
        <form action="form-post.php" method="post">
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
        <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
            <?php if (count($errors) > 0): ?>
                <div class="alert alert-danger mt-3">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php else: ?>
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
                </div><?php endif; ?>
            </div><?php endif; ?>
    </section>
</main>

<?php require __DIR__ . "/includes/footer.php" ?>