<?php

$pageTitle = 'Thêm sản phẩm';

require_once '/var/www/src/config/database.php';

$error = '';

$sqlCategories = "
    SELECT CategoryID, CategoryName
    FROM categories
    ORDER BY CategoryName
";

$categories = $conn->query($sqlCategories);

$sqlSuppliers = "
    SELECT SupplierID, SupplierName
    FROM suppliers
    ORDER BY SupplierName
";

$suppliers = $conn->query($sqlSuppliers);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $productCode = trim($_POST['product_code'] ?? '');
    $productName = trim($_POST['product_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $unit = trim($_POST['unit'] ?? '');

    $price = (float) ($_POST['price'] ?? 0);
    $stockQuantity = (int) ($_POST['stock_quantity'] ?? 0);

    $categoryID = (int) ($_POST['category_id'] ?? 0);
    $supplierID = (int) ($_POST['supplier_id'] ?? 0);

    $isActive = isset($_POST['is_active']) ? 1 : 0;

    if ($productCode === '') {
        $error = 'Mã sản phẩm không được để trống.';

    } elseif ($productName === '') {
        $error = 'Tên sản phẩm không được để trống.';

    } elseif ($price < 0) {
        $error = 'Giá sản phẩm không hợp lệ.';

    } elseif ($stockQuantity < 0) {
        $error = 'Số lượng tồn kho không hợp lệ.';

    } elseif ($categoryID <= 0) {
        $error = 'Vui lòng chọn danh mục.';

    } elseif ($supplierID <= 0) {
        $error = 'Vui lòng chọn nhà cung cấp.';

    } else {

        $sql = "
            INSERT INTO products
            (
                ProductCode,
                ProductName,
                Description,
                Unit,
                Price,
                StockQuantity,
                IsActive,
                SupplierID,
                CategoryID
            )
            VALUES
            (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            'ssssdiiii',
            $productCode,
            $productName,
            $description,
            $unit,
            $price,
            $stockQuantity,
            $isActive,
            $supplierID,
            $categoryID
        );

        if ($stmt->execute()) {
            $stmt->close();
            if ($categories instanceof mysqli_result) {
                $categories->free();
            }
            if ($suppliers instanceof mysqli_result) {
                $suppliers->free();
            }
            header('Location: /admin/products/');
            exit;
        }

        $error = 'Không thể thêm sản phẩm.';
        $stmt->close();
    }
}

require_once '/var/www/src/includes/admin/header.php';
require_once '/var/www/src/includes/admin/navbar.php';
?>

<style>
    body {
        background-color: #f4f7fb;
    }
    .form-shell {
        max-width: 920px;
    }
    .product-card {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        background: #ffffff;
    }
    .section-label {
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #2563eb;
        margin-bottom: 0.75rem;
    }
    .form-control:focus,
    .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.15);
    }
</style>

<main class="container form-shell py-4 py-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-semibold text-dark mb-1">Thêm sản phẩm mới</h1>
            <p class="text-muted small mb-0">Điền thông tin cơ bản để lưu sản phẩm vào hệ thống quản lý.</p>
        </div>
        <a href="/admin/products/" class="btn btn-outline-secondary rounded-3">
            &larr; Danh sách sản phẩm
        </a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-4" role="alert">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="card product-card">
        <div class="card-body p-4 p-md-5">
            <form method="post" novalidate>
                <div class="section-label">Thông tin định danh</div>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="product_code" class="form-label fw-medium">Mã sản phẩm <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="product_code"
                            name="product_code"
                            class="form-control"
                            placeholder="VD: SP004"
                            value="<?= htmlspecialchars($_POST['product_code'] ?? '') ?>"
                            required
                        >
                    </div>

                    <div class="col-md-8">
                        <label for="product_name" class="form-label fw-medium">Tên sản phẩm <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="product_name"
                            name="product_name"
                            class="form-control"
                            placeholder="Nhập tên sản phẩm"
                            value="<?= htmlspecialchars($_POST['product_name'] ?? '') ?>"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="category_id" class="form-label fw-medium">Danh mục <span class="text-danger">*</span></label>
                        <select id="category_id" name="category_id" class="form-select" required>
                            <option value="">-- Chọn danh mục --</option>
                            <?php if ($categories instanceof mysqli_result): ?>
                                <?php while ($cat = $categories->fetch_assoc()): ?>
                                    <option
                                        value="<?= (int) $cat['CategoryID'] ?>"
                                        <?= (int) ($_POST['category_id'] ?? 0) === (int) $cat['CategoryID'] ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars($cat['CategoryName']) ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="supplier_id" class="form-label fw-medium">Nhà cung cấp <span class="text-danger">*</span></label>
                        <select id="supplier_id" name="supplier_id" class="form-select" required>
                            <option value="">-- Chọn nhà cung cấp --</option>
                            <?php if ($suppliers instanceof mysqli_result): ?>
                                <?php while ($sup = $suppliers->fetch_assoc()): ?>
                                    <option
                                        value="<?= (int) $sup['SupplierID'] ?>"
                                        <?= (int) ($_POST['supplier_id'] ?? 0) === (int) $sup['SupplierID'] ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars($sup['SupplierName']) ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>

                <hr class="my-4 text-secondary-subtle">

                <div class="section-label">Giá &amp; Tồn kho</div>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="unit" class="form-label fw-medium">Đơn vị tính</label>
                        <input
                            type="text"
                            id="unit"
                            name="unit"
                            class="form-control"
                            placeholder="VD: Cái, Hộp, Bộ"
                            value="<?= htmlspecialchars($_POST['unit'] ?? 'Cái') ?>"
                        >
                    </div>

                    <div class="col-md-4">
                        <label for="price" class="form-label fw-medium">Giá bán (đ) <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            id="price"
                            name="price"
                            class="form-control"
                            value="<?= htmlspecialchars($_POST['price'] ?? '0') ?>"
                            required
                        >
                    </div>

                    <div class="col-md-4">
                        <label for="stock_quantity" class="form-label fw-medium">Số lượng tồn kho <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            min="0"
                            id="stock_quantity"
                            name="stock_quantity"
                            class="form-control"
                            value="<?= htmlspecialchars($_POST['stock_quantity'] ?? '0') ?>"
                            required
                        >
                    </div>
                </div>

                <hr class="my-4 text-secondary-subtle">

                <div class="section-label">Mô tả &amp; Trạng thái</div>
                <div class="mb-3">
                    <label for="description" class="form-label fw-medium">Mô tả sản phẩm</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        class="form-control"
                        placeholder="Thông số, ghi chú ngắn cho sản phẩm..."
                    ><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                </div>

                <div class="p-3 rounded-3 bg-light border mb-4">
                    <div class="form-check mb-0">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="is_active"
                            name="is_active"
                            <?= (!isset($_POST['product_name']) || isset($_POST['is_active'])) ? 'checked' : '' ?>
                        >
                        <label class="form-check-label fw-medium text-dark" for="is_active">
                            Hiển thị sản phẩm trên trang bán hàng
                        </label>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary px-4 rounded-3">
                        Lưu sản phẩm
                    </button>
                    <a href="/admin/products/" class="btn btn-light border px-4 rounded-3">
                        Hủy
                    </a>
                </div>
            </form>
        </div>
    </div>
</main>

<?php
if ($categories instanceof mysqli_result) {
    $categories->free();
}
if ($suppliers instanceof mysqli_result) {
    $suppliers->free();
}

require_once '/var/www/src/includes/admin/footer.php';