<?php
require 'init.php';
require 'layout/header.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM employees WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
    set_flash('Nhân viên không tồn tại', 'error');
    header('Location: index.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = array_merge($data, $_POST);

    if (strlen(trim($data['full_name'])) < 3 || strlen($data['full_name']) > 120)
        $errors['full_name'] = 'Họ tên 3–120 ký tự';

    if (!is_valid_email($data['email'])) {
        $errors['email'] = 'Email không hợp lệ';
    } else {
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM employees WHERE email=? AND id!=?"
        );
        $stmt->execute([$data['email'], $id]);
        if ($stmt->fetchColumn() > 0)
            $errors['email'] = 'Email đã tồn tại';
    }

    if (trim($data['position']) === '')
        $errors['position'] = 'Vị trí bắt buộc';

    if ($data['salary'] !== '' && (!is_numeric($data['salary']) || $data['salary'] < 0))
        $errors['salary'] = 'Lương phải ≥ 0';

    if (!in_array($data['status'], ['0','1'], true))
        $errors['status'] = 'Status không hợp lệ';

    if (!$errors) {
        $sql = "UPDATE employees SET
                full_name=?, email=?, phone=?, position=?, salary=?, status=?, updated_at=NOW()
                WHERE id=?";

        $pdo->prepare($sql)->execute([
            $data['full_name'],
            $data['email'],
            $data['phone'],
            $data['position'],
            $data['salary'] ?: null,
            $data['status'],
            $id
        ]);

        set_flash('Cập nhật thành công');
        header('Location: index.php');
        exit;
    }
}
?>

<h1>Sửa nhân viên</h1>

<form method="post">
    <label>Họ tên</label>
    <input name="full_name" value="<?= e($data['full_name']) ?>">
    <div class="error"><?= $errors['full_name'] ?? '' ?></div>

    <label>Email</label>
    <input name="email" value="<?= e($data['email']) ?>">
    <div class="error"><?= $errors['email'] ?? '' ?></div>

    <label>Số điện thoại</label>
    <input name="phone" value="<?= e($data['phone']) ?>">

    <label>Vị trí</label>
    <input name="position" value="<?= e($data['position']) ?>">
    <div class="error"><?= $errors['position'] ?? '' ?></div>

    <label>Lương</label>
    <input name="salary" value="<?= e($data['salary']) ?>">
    <div class="error"><?= $errors['salary'] ?? '' ?></div>

    <label>Status</label>
    <select name="status">
        <option value="1" <?= $data['status']==1?'selected':'' ?>>Active</option>
        <option value="0" <?= $data['status']==0?'selected':'' ?>>Inactive</option>
    </select>

    <br><br>
    <button class="btn btn-edit">Update</button>
    <a href="index.php">Back</a>
</form>

<?php require 'layout/footer.php'; ?>
