<?php

require_once '/var/www/src/config/session.php';
require_once '/var/www/src/config/database.php';

$sqlCategories = "
    SELECT
        CategoryID,
        CategoryName
    FROM categories
    ORDER BY CategoryName
";

$categoryResult = $conn->query($sqlCategories);

$categories = [];

if ($categoryResult instanceof mysqli_result) {
    while ($category = $categoryResult->fetch_assoc()) {
        $categories[] = $category;
    }

    $categoryResult->free();
}

$categoryID = isset($_GET['category'])
    ? (int) $_GET['category']
    : 0;

if ($categoryID < 0) {
    $categoryID = 0;
}

$keyword = isset($_GET['keyword'])
    ? trim($_GET['keyword'])
    : '';

$itemsPerPage = 6;

$page = isset($_GET['page'])
    ? (int) $_GET['page']
    : 1;

if ($page < 1) {
    $page = 1;
}

$searchKeyword = '%' . $keyword . '%';

$sqlWhere = "
    FROM
        products p,
        categories c
    WHERE
        p.CategoryID = c.CategoryID
        AND p.IsActive = 1
";

if ($categoryID > 0) {
    $sqlWhere .= "
        AND p.CategoryID = ?
    ";
}

if ($keyword !== '') {
    $sqlWhere .= "
        AND (
            p.ProductName LIKE ?
            OR p.ProductCode LIKE ?
        )
    ";
}

$sqlCount = "
    SELECT
        COUNT(*) AS TotalProducts
" . $sqlWhere;

$stmtCount = $conn->prepare($sqlCount);

if ($categoryID > 0 && $keyword !== '') {
    $stmtCount->bind_param(
        'iss',
        $categoryID,
        $searchKeyword,
        $searchKeyword
    );
} elseif ($categoryID > 0) {
    $stmtCount->bind_param(
        'i',
        $categoryID
    );
} elseif ($keyword !== '') {
    $stmtCount->bind_param(
        'ss',
        $searchKeyword,
        $searchKeyword
    );
}

$stmtCount->execute();

$countResult = $stmtCount->get_result();
$countRow = $countResult ? $countResult->fetch_assoc() : null;

$totalProducts = $countRow ? (int) $countRow['TotalProducts'] : 0;

if ($countResult instanceof mysqli_result) {
    $countResult->free();
}
$stmtCount->close();

$totalPages = (int) ceil(
    $totalProducts / $itemsPerPage
);

if ($totalPages < 1) {
    $totalPages = 1;
}

if ($totalPages > 0 && $page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $itemsPerPage;

$sqlProducts = "
    SELECT
        p.ProductID,
        p.ProductCode,
        p.ProductName,
        p.Price,
        c.CategoryName,

        (
            SELECT pi.ImageFile
            FROM product_images pi
            WHERE pi.ProductID = p.ProductID
              AND pi.IsPrimary = 1
            LIMIT 1
        ) AS ImageFile
" . $sqlWhere . "
    ORDER BY
        p.ProductID DESC
    LIMIT ? OFFSET ?
";

$stmtProducts = $conn->prepare($sqlProducts);

if ($categoryID > 0 && $keyword !== '') {
    $stmtProducts->bind_param(
        'issii',
        $categoryID,
        $searchKeyword,
        $searchKeyword,
        $itemsPerPage,
        $offset
    );
} elseif ($categoryID > 0) {
    $stmtProducts->bind_param(
        'iii',
        $categoryID,
        $itemsPerPage,
        $offset
    );
} elseif ($keyword !== '') {
    $stmtProducts->bind_param(
        'ssii',
        $searchKeyword,
        $searchKeyword,
        $itemsPerPage,
        $offset
    );
} else {
    $stmtProducts->bind_param(
        'ii',
        $itemsPerPage,
        $offset
    );
}

$stmtProducts->execute();
$result = $stmtProducts->get_result();

$pageTitle = 'Sản phẩm';

require_once '/var/www/src/includes/frontend/header.php';
require_once '/var/www/src/includes/frontend/navbar.php';
?>

<main class="container py-5">

    <div class="mb-4">

        <h1>Sản phẩm</h1>

        <p class="text-muted">
            Khám phá các sản phẩm hiện có tại cửa hàng.
        </p>

    </div>

    <form
        method="get"
        action="/products.php"
        class="row g-3 mb-4"
    >

        <div class="col-md-6 col-lg-4">

            <label
                for="keyword"
                class="form-label"
            >
                Tìm sản phẩm
            </label>

            <input
                type="text"
                name="keyword"
                id="keyword"
                class="form-control"
                value="<?= htmlspecialchars($keyword) ?>"
                placeholder="Nhập tên hoặc mã sản phẩm"
            >

        </div>

        <div class="col-md-6 col-lg-4">

            <label
                for="category"
                class="form-label"
            >
                Danh mục
            </label>

            <select
                name="category"
                id="category"
                class="form-select"
            >

                <option value="0">
                    Tất cả danh mục
                </option>

                <?php foreach ($categories as $category): ?>

                    <option
                        value="<?= (int) $category['CategoryID'] ?>"
                        <?=
                            $categoryID ===
                            (int) $category['CategoryID']
                                ? 'selected'
                                : ''
                        ?>
                    >
                        <?=
                            htmlspecialchars(
                                $category['CategoryName']
                            )
                        ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="col-md-auto align-self-end">

            <button
                type="submit"
                class="btn btn-primary"
            >
                Tìm kiếm
            </button>

            <a
                href="/products.php"
                class="btn btn-outline-secondary"
            >
                Xóa bộ lọc
            </a>

        </div>

    </form>

    <p class="text-muted">
        Tìm thấy
        <strong><?= $totalProducts ?></strong>
        sản phẩm.
    </p>

    <?php if ($result && $result->num_rows > 0): ?>

        <div class="row g-4">

            <?php while ($product = $result->fetch_assoc()): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="card h-100">

                        <?php if (!empty($product['ImageFile'])): ?>

                            <div
                                class="bg-light d-flex
                                       align-items-center
                                       justify-content-center
                                       p-3"
                                style="height: 260px;"
                            >

                                <img
                                    src="/uploads/products/<?=
                                        htmlspecialchars(
                                            $product['ImageFile']
                                        )
                                    ?>"
                                    alt="<?=
                                        htmlspecialchars(
                                            $product['ProductName']
                                        )
                                    ?>"
                                    style="
                                        width: 100%;
                                        height: 100%;
                                        object-fit: contain;
                                    "
                                >

                            </div>

                        <?php else: ?>

                            <div
                                class="bg-light d-flex
                                       align-items-center
                                       justify-content-center
                                       text-muted"
                                style="height: 260px;"
                            >
                                Chưa có hình ảnh
                            </div>

                        <?php endif; ?>

                        <div class="card-body d-flex flex-column">

                            <p class="text-muted small mb-1">
                                <?=
                                    htmlspecialchars(
                                        $product['CategoryName']
                                    )
                                ?>
                            </p>

                            <h5 class="card-title">
                                <?=
                                    htmlspecialchars(
                                        $product['ProductName']
                                    )
                                ?>
                            </h5>

                            <p class="text-muted small">
                                Mã sản phẩm:
                                <?=
                                    htmlspecialchars(
                                        $product['ProductCode']
                                    )
                                ?>
                            </p>

                            <p class="fw-bold fs-5 mb-3">
                                <?=
                                    number_format(
                                        (float) $product['Price'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?> đ
                            </p>

                            <a
                                href="/product-detail.php?id=<?=
                                    (int) $product['ProductID']
                                ?>"
                                class="btn btn-outline-primary mt-auto"
                            >
                                Xem chi tiết
                            </a>

                        </div>

                    </div>

                </div>

            <?php endwhile; ?>

        </div>

        <?php if ($totalPages > 1): ?>

            <style>
                .techstore-pagination-wrap,
                .techstore-pagination-wrap nav,
                .techstore-pagination-wrap .pagination {
                    background: transparent !important;
                    background-color: transparent !important;
                    box-shadow: none !important;
                    border: 0 !important;
                }

                .techstore-pagination-wrap .page-link {
                    background-color: #ffffff !important;
                    color: #111111 !important;
                    border-color: #111111 !important;
                }

                .techstore-pagination-wrap .page-link:hover {
                    background-color: #e9ecef !important;
                    color: #111111 !important;
                    border-color: #111111 !important;
                }

                .techstore-pagination-wrap .page-item.active .page-link,
                .techstore-pagination-wrap .page-prev-next .page-link,
                .techstore-pagination-wrap .page-prev-next.disabled .page-link {
                    background-color: #111111 !important;
                    color: #ffffff !important;
                    border-color: #111111 !important;
                }

                .techstore-pagination-wrap .page-prev-next .page-link:hover {
                    background-color: #2b2b2b !important;
                    color: #ffffff !important;
                    border-color: #2b2b2b !important;
                }
            </style>

            <div class="techstore-pagination-wrap mt-5">
                <nav aria-label="Phân trang sản phẩm">

                    <ul
                        class="pagination
                               justify-content-center
                               flex-wrap
                               mb-0"
                    >

                        <?php
                        $previousQuery = http_build_query([
                            'keyword'  => $keyword,
                            'category' => $categoryID,
                            'page'     => max(1, $page - 1),
                        ]);
                        ?>

                        <li class="page-item page-prev-next <?= $page <= 1 ? 'disabled' : '' ?>">
                            <a
                                class="page-link bg-dark text-white border-dark"
                                href="/products.php?<?= htmlspecialchars($previousQuery) ?>"
                            >
                                &laquo; Trước
                            </a>
                        </li>

                        <?php for (
                            $pageNumber = 1;
                            $pageNumber <= $totalPages;
                            $pageNumber++
                        ): ?>

                            <?php
                            $query = http_build_query([
                                'keyword'  => $keyword,
                                'category' => $categoryID,
                                'page'     => $pageNumber,
                            ]);
                            ?>

                            <li class="page-item <?= $pageNumber === $page ? 'active' : '' ?>">
                                <a
                                    class="page-link"
                                    href="/products.php?<?= htmlspecialchars($query) ?>"
                                >
                                    <?= $pageNumber ?>
                                </a>
                            </li>

                        <?php endfor; ?>

                        <?php
                        $nextQuery = http_build_query([
                            'keyword'  => $keyword,
                            'category' => $categoryID,
                            'page'     => min(
                                $totalPages,
                                $page + 1
                            ),
                        ]);
                        ?>

                        <li
                            class="page-item page-prev-next <?=
                                $page >= $totalPages
                                    ? 'disabled'
                                    : ''
                            ?>"
                        >
                            <a
                                class="page-link bg-dark text-white border-dark"
                                href="/products.php?<?= htmlspecialchars($nextQuery) ?>"
                            >
                                Sau &raquo;
                            </a>
                        </li>

                    </ul>

                </nav>
            </div>

        <?php endif; ?>

    <?php else: ?>

        <div class="alert alert-info">
            Không tìm thấy sản phẩm nào phù hợp.
        </div>

    <?php endif; ?>

</main>

<?php

if ($result instanceof mysqli_result) {
    $result->free();
}
$stmtProducts->close();

require_once '/var/www/src/includes/frontend/footer.php';