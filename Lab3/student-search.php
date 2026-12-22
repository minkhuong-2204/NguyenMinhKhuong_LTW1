<?php require __DIR__ . "/includes/header.php" ?>

<?php
$students = [
    ['fullname' => 'Nguyễn Văn An',  'age' => 19, 'email' => 'an.nv@example.com',     'gender' => 1, 'mclass' => 'CCQ2511C'],
    ['fullname' => 'Trần Thị Bình',  'age' => 20, 'email' => 'binh.tt@example.com',   'gender' => 2, 'mclass' => 'CCQ2511D'],
    ['fullname' => 'Lê Hoàng Cường', 'age' => 18, 'email' => 'cuong.lh@example.com',  'gender' => 1, 'mclass' => 'CCQ2511C'],
    ['fullname' => 'Phạm Minh Dung', 'age' => 21, 'email' => 'dung.pm@example.com',   'gender' => 2, 'mclass' => 'CCQ2511C'],
    ['fullname' => 'Hoàng Đức Em',   'age' => 19, 'email' => 'em.hd@example.com',     'gender' => 1, 'mclass' => 'CCQ2511D'],
    ['fullname' => 'Vũ Thị Phương',  'age' => 20, 'email' => 'phuong.vt@example.com', 'gender' => 2, 'mclass' => 'CCQ2511C'],
    ['fullname' => 'Đặng Quốc Gia',  'age' => 22, 'email' => 'gia.dq@example.com',    'gender' => 1, 'mclass' => 'CCQ2511D'],
    ['fullname' => 'Bùi Ngọc Hân',   'age' => 18, 'email' => 'han.bn@example.com',    'gender' => 2, 'mclass' => 'CCQ2511D'],
    ['fullname' => 'Đỗ Tuấn Kiệt',   'age' => 21, 'email' => 'kiet.dt@example.com',   'gender' => 1, 'mclass' => 'CCQ2511C'],
    ['fullname' => 'Ngô Thanh Lan',  'age' => 19, 'email' => 'lan.nt@example.com',    'gender' => 2, 'mclass' => 'CCQ2511D']
];

$fullname = '';
$gender  = '';
$mclass  = '';
$errors  = [];
$results = [];

$validGenders = ['1', '2'];
$validClasses = ['CCQ2511C', 'CCQ2511D'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $gender  = $_POST['gender'] ?? '';
    $mclass  = $_POST['mclass'] ?? '';

    if (mb_strlen($fullname) > 50) {
        $errors[] = "Từ khóa họ tên không được vượt quá 50 ký tự.";
    }
    if ($gender !== '' && !in_array($gender, $validGenders, true)) {
        $errors[] = "Giá trị giới tính không hợp lệ.";
    }
    if ($mclass !== '' && !in_array($mclass, $validClasses, true)) {
        $errors[] = "Giá trị lớp học không hợp lệ.";
    }

    if (empty($errors)) { 

        foreach ($students as $sv) {
            $isMatch = true;

            if ($fullname !== '' && stripos($sv['fullname'], $fullname) ===false ) {
                $isMatch = false;
            }
            
            if ($gender !== '' && $sv['gender'] !== (int)$gender) {
                $isMatch = false;
            }

            if ($mclass !== '' && $sv['mclass'] !== $mclass) {
                $isMatch = false;
            }

            if ($isMatch) {
                $results[] = $sv;
            }
        }
    } else {
        $results = [];
    }
}
?>

<div class="container py-5">
    <h3 class="mb-4 text-primary">Tra cứu thông tin sinh viên</h3>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="student-search.php" method="post">
                <div class="mb-3">
                    <label for="fullname">Họ và tên</label>
                    <input type="text" class="form-control"
                        id="fullname" name="fullname" placeholder="Nhập họ tên">
                </div>
                <div class="mb-3">
                    <label class="form-label d-block">Giới tính</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="male" value="1">
                        <label class="form-check-label" for="male">Nam</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="female" value="2">
                        <label class="form-check-label" for="female">Nữ</label>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="mclass" class="form-label">Lớp</label>
                    <select class="form-select" id="mclass" name="mclass">
                        <option value="" selected >-- Chọn All lớp --</option>
                        <option value="CCQ2511C">CCQ2511C</option>
                        <option value="CCQ2511D">CCQ2511D</option>
                    </select>
                </div>
                <div class="d-flex justify-content-center gap-3">
                    <button type="submit" class="btn btn-primary">
                        Search
                    </button>
                    <button type="reset" class="btn btn-secondary">
                        Làm lại
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php else: ?>
        <div class="mb-3">
            <span class="badge bg-info text-dark fs-6">
                Tìm thấy: <?= count($results) ?> sinh viên
            </span>
        </div>

        <?php if (count($results) === 0): ?>
            <div class="alert alert-warning text-center">
                Không tìm thấy sinh viên phù hợp với điều kiện tìm kiếm.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover bg-white align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>STT</th>
                            <th>Họ và tên</th>
                            <th>Tuổi</th>
                            <th>Email</th>
                            <th>Giới tính</th>
                            <th>Lớp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $stt = 1; ?>
                        <?php foreach ($results as $sv): ?>
                            <tr>
                                <td class="text-center"><?= $stt++ ?></td>
                                <td><?= htmlspecialchars($sv['fullname']) ?></td>
                                <td><?= htmlspecialchars($sv['age']) ?></td>
                                <td><?= htmlspecialchars($sv['email']) ?></td>
                                <td><?= $sv['gender'] === 1 ? 'Nam' : 'Nữ' ?></td>
                                <td><?= htmlspecialchars($sv['mclass']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require __DIR__ . "/includes/footer.php" ?>