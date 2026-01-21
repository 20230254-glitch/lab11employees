<?php
require 'init.php';
require 'layout/header.php';

$kw = $_GET['keyword'] ?? '';

$sql = "SELECT * FROM employees
        WHERE full_name LIKE :kw OR email LIKE :kw
        ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute(['kw' => "%$kw%"]);
$rows = $stmt->fetchAll();
?>

<h1>Danh sách nhân viên</h1>

<?php show_flash(); ?>

<div class="toolbar">
    <form method="get" class="search-box">
        <input name="keyword" placeholder="Tìm tên hoặc email"
               value="<?= e($kw) ?>">
        <button type="submit">Tìm</button>
    </form>

    <a class="btn btn-add" href="create.php">+ Thêm mới</a>
</div>

<table>
<tr>
    <th>ID</th>
    <th>Họ tên</th>
    <th>Email</th>
    <th>Vị trí</th>
    <th>Lương</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php foreach ($rows as $r): ?>
<tr>
    <td><?= $r['id'] ?></td>
    <td><?= e($r['full_name']) ?></td>
    <td><?= e($r['email']) ?></td>
    <td><?= e($r['position']) ?></td>
    <td><?= $r['salary'] ?></td>
    <td><?= $r['status'] ? 'Active' : 'Inactive' ?></td>
    <td>
        <a class="btn btn-edit" href="edit.php?id=<?= $r['id'] ?>">Edit</a>
        <a class="btn btn-del"
           onclick="return confirm('Xóa nhân viên?')"
           href="delete.php?id=<?= $r['id'] ?>">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<?php require 'layout/footer.php'; ?>
