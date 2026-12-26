<?php

$pageTitle = 'Quản lý Người giao hàng';

require_once '/var/www/src/config/database.php';

$errors = [];
$success = '';

// Kiểm tra bảng shippers có cột IsActive hay không để tránh lỗi SQL
$hasIsActive = false;
$colCheck = $conn->query("SHOW COLUMNS FROM shippers LIKE 'IsActive'");
if ($colCheck && $colCheck->num_rows > 0) {
    $hasIsActive = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create' || $action === 'update') {
        $shipperID   = (int) ($_POST['shipper_id'] ?? 0);
        $shipperName = trim($_POST['shipper_name'] ?? '');
        $phone       = trim($_POST['phone'] ?? '');
        $email       = trim($_POST['email'] ?? '');
        $isActive    = isset($_POST['is_active']) ? 1 : 0;

        if ($shipperName === '') {
            $errors[] = 'Vui lòng nhập tên người giao hàng / đơn vị vận chuyển.';
        }
        if ($phone === '') {
            $errors[] = 'Vui lòng nhập số điện thoại.';
        }

        if (empty($errors)) {
            if ($action === 'create') {
                if ($hasIsActive) {
                    $stmt = $conn->prepare(
                        'INSERT INTO shippers (ShipperName, Phone, Email, IsActive) VALUES (?, ?, ?, ?)'
                    );
                    $stmt->bind_param('sssi', $shipperName, $phone, $email, $isActive);
                } else {
                    $stmt = $conn->prepare(
                        'INSERT INTO shippers (ShipperName, Phone, Email) VALUES (?, ?, ?)'
                    );
                    $stmt->bind_param('sss', $shipperName, $phone, $email);
                }

                if ($stmt->execute()) {
                    $success = 'Đã thêm người giao hàng mới.';
                } else {
                    $errors[] = 'Lỗi thêm dữ liệu: ' . $stmt->error;
                }
                $stmt->close();
            } else {
                if ($shipperID <= 0) {
                    $errors[] = 'ID người giao hàng không hợp lệ.';
                } else {
                    if ($hasIsActive) {
                        $stmt = $conn->prepare(
                            'UPDATE shippers SET ShipperName = ?, Phone = ?, Email = ?, IsActive = ? WHERE ShipperID = ?'
                        );
                        $stmt->bind_param('sssii', $shipperName, $phone, $email, $isActive, $shipperID);
                    } else {
                        $stmt = $conn->prepare(
                            'UPDATE shippers SET ShipperName = ?, Phone = ?, Email = ? WHERE ShipperID = ?'
                        );
                        $stmt->bind_param('sssi', $shipperName, $phone, $email, $shipperID);
                    }

                    if ($stmt->execute()) {
                        $success = 'Đã cập nhật thông tin người giao hàng.';
                    } else {
                        $errors[] = 'Lỗi cập nhật: ' . $stmt->error;
                    }
                    $stmt->close();
                }
            }
        }
    } elseif ($action === 'toggle_active' && $hasIsActive) {
        $shipperID = (int) ($_POST['shipper_id'] ?? 0);
        if ($shipperID > 0) {
            $stmt = $conn->prepare(
                'UPDATE shippers SET IsActive = IF(IsActive = 1, 0, 1) WHERE ShipperID = ?'
            );
            $stmt->bind_param('i', $shipperID);
            $stmt->execute();
            $stmt->close();
            $success = 'Đã cập nhật trạng thái hoạt động.';
        }
    } elseif ($action === 'delete') {
        $shipperID = (int) ($_POST['shipper_id'] ?? 0);
        if ($shipperID > 0) {
            $stmt = $conn->prepare('DELETE FROM shippers WHERE ShipperID = ?');
            $stmt->bind_param('i', $shipperID);
            if ($stmt->execute()) {
                $success = 'Đã xóa người giao hàng.';
            } else {
                $errors[] = 'Không thể xóa (có thể đang được tham chiếu ở đơn hàng).';
            }
            $stmt->close();
        }
    }
}

$editing = null;
$editID = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
if ($editID > 0) {
    $stmtEdit = $conn->prepare('SELECT * FROM shippers WHERE ShipperID = ?');
    $stmtEdit->bind_param('i', $editID);
    $stmtEdit->execute();
    $editing = $stmtEdit->get_result()->fetch_assoc();
    $stmtEdit->close();
}

$shippers = [];
$resList = $conn->query('SELECT * FROM shippers ORDER BY ShipperID DESC');
if ($resList) {
    while ($row = $resList->fetch_assoc()) {
        $shippers[] = $row;
    }
    $resList->free();
}

require_once '/var/www/src/includes/admin/header.php';
require_once '/var/www/src/includes/admin/navbar.php';
?>

<main class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">Quản lý Người giao hàng (Shippers)</h1>
        <?php if ($editing): ?>
            <a href="/admin/shippers/" class="btn btn-outline-secondary btn-sm">Hủy sửa</a>
        <?php endif; ?>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header fw-semibold">
            <?= $editing ? 'Sửa người giao hàng #' . (int) $editing['ShipperID'] : 'Thêm người giao hàng' ?>
        </div>
        <div class="card-body">
            <form method="POST" action="/admin/shippers/<?= $editing ? '?edit=' . (int) $editing['ShipperID'] : '' ?>" class="row g-3">
                <input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>">
                <?php if ($editing): ?>
                    <input type="hidden" name="shipper_id" value="<?= (int) $editing['ShipperID'] ?>">
                <?php endif; ?>

                <div class="col-md-4">
                    <label class="form-label">Tên người giao hàng / Đơn vị (*)</label>
                    <input
                        type="text"
                        name="shipper_name"
                        class="form-control"
                        required
                        value="<?= htmlspecialchars($editing['ShipperName'] ?? '') ?>"
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label">Số điện thoại (*)</label>
                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        required
                        value="<?= htmlspecialchars($editing['Phone'] ?? '') ?>"
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label">Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="<?= htmlspecialchars($editing['Email'] ?? '') ?>"
                    >
                </div>

                <?php if ($hasIsActive): ?>
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="is_active"
                                id="shipperActive"
                                <?= (!isset($editing['IsActive']) || (int) $editing['IsActive'] === 1) ? 'checked' : '' ?>
                            >
                            <label class="form-check-label" for="shipperActive">Hoạt động</label>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <?= $editing ? 'Lưu cập nhật' : 'Thêm mới' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;">ID</th>
                            <th>Tên người giao hàng</th>
                            <th>Số điện thoại</th>
                            <th>Email</th>
                            <?php if ($hasIsActive): ?>
                                <th>Trạng thái</th>
                            <?php endif; ?>
                            <th class="text-end" style="width: 210px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($shippers)): ?>
                            <tr>
                                <td colspan="<?= $hasIsActive ? 6 : 5 ?>" class="text-center text-muted py-4">
                                    Chưa có người giao hàng nào.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($shippers as $s): ?>
                                <tr>
                                    <td><?= (int) $s['ShipperID'] ?></td>
                                    <td class="fw-medium"><?= htmlspecialchars($s['ShipperName'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($s['Phone'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($s['Email'] ?? '') ?></td>
                                    <?php if ($hasIsActive): ?>
                                        <td>
                                            <?php if ((int) ($s['IsActive'] ?? 1) === 1): ?>
                                                <span class="badge bg-success">Hoạt động</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Ngưng</span>
                                            <?php endif; ?>
                                        </td>
                                    <?php endif; ?>
                                    <td class="text-end">
                                        <a href="/admin/shippers/?edit=<?= (int) $s['ShipperID'] ?>" class="btn btn-sm btn-outline-primary">Sửa</a>

                                        <?php if ($hasIsActive): ?>
                                            <form method="POST" action="" class="d-inline">
                                                <input type="hidden" name="action" value="toggle_active">
                                                <input type="hidden" name="shipper_id" value="<?= (int) $s['ShipperID'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary">Đổi TT</button>
                                            </form>
                                        <?php endif; ?>

                                        <form method="POST" action="" class="d-inline" onsubmit="return confirm('Xóa người giao hàng này?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="shipper_id" value="<?= (int) $s['ShipperID'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</main>

<?php
require_once '/var/www/src/includes/admin/footer.php';
$conn->close();