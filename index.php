<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Shop sản phẩm</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f5f5fa;
    font-family: 'Segoe UI', sans-serif;
}

.header {
    background: #1a94ff;
    color: white;
    padding: 12px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    font-weight: bold;
    font-size: 20px;
}

.actions {
    display: flex;
    gap: 20px;
    align-items: center;
}

.cart {
    position: relative;
}

.cart-badge {
    position: absolute;
    top: -5px;
    right: -10px;
    background: red;
    color: white;
    font-size: 12px;
    border-radius: 50%;
    padding: 2px 6px;
}

.sidebar {
    background: white;
    padding: 16px;
    border-radius: 12px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.05);
}

.category-item {
    padding: 10px 12px;
    cursor: pointer;
    border-radius: 8px;
    transition: 0.2s;
    margin-bottom: 4px;
}

.category-item:hover {
    background: #e6f2ff;
    color: #1a94ff;
}

.category-item.active {
    background: #dbeafe;
    font-weight: bold;
    color: #0d6efd;
}

.product-card {
    border-radius: 14px;
    height: 100%;
    border: none;
    box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    transition: 0.25s;
    overflow: hidden;
}

.product-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 24px rgba(0,0,0,0.10);
}

.badge-sale {
    position: absolute;
    top: 12px;
    left: 12px;
    background: red;
    color: white;
    padding: 4px 9px;
    border-radius: 8px;
    font-size: 13px;
    z-index: 2;
}

.price {
    color: #ff424e;
    font-weight: bold;
    font-size: 20px;
}

.old-price {
    text-decoration: line-through;
    color: gray;
    font-size: 14px;
}

.product-meta {
    font-size: 14px;
    color: #666;
}

.product-thumb {
    height: 180px;
    background: linear-gradient(135deg, #eef6ff, #f8fbff);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 48px;
}

.toolbar {
    background: white;
    border-radius: 12px;
    padding: 14px 16px;
    margin-bottom: 16px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.05);
}

.pagination-wrap {
    margin-top: 24px;
    display: flex;
    justify-content: center;
}

.footer {
    margin-top: 40px;
    background: #0b74e5;
    color: white;
    text-align: center;
    padding: 20px;
}

.loading-box {
    background: white;
    padding: 30px;
    border-radius: 12px;
    text-align: center;
    color: #666;
    box-shadow: 0 4px 14px rgba(0,0,0,0.05);
}

@media (max-width: 768px) {
    .header {
        flex-direction: column;
        gap: 8px;
        align-items: flex-start;
    }
}
</style>
</head>

<body>

<div class="header">
    <div class="logo">🐾 Pet Shop</div>
    <div class="actions">
        <div>👤 Tài khoản</div>
        <div class="cart">
            🛒 Giỏ hàng
            <span class="cart-badge">3</span>
        </div>
    </div>
</div>

<div class="container mt-4">
    <div class="row g-3">
        <div class="col-lg-3">
            <div class="sidebar">
                <h5 class="mb-3">Danh mục</h5>
                <div id="category-list"></div>

                <hr>

                <input type="text" id="search" class="form-control mb-2" placeholder="🔍 Tìm sản phẩm...">

                <h6 class="mt-3">Lọc theo giá</h6>
                <input type="number" id="minPrice" class="form-control mb-2" placeholder="Giá từ">
                <input type="number" id="maxPrice" class="form-control mb-3" placeholder="Đến">

                <div class="d-grid gap-2">
                    <button class="btn btn-primary" id="btnFilter">Áp dụng</button>
                    <button class="btn btn-outline-secondary" id="btnReset">Đặt lại</button>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="toolbar d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <strong>Sản phẩm</strong>
                    <div class="text-muted small" id="product-summary">Đang tải dữ liệu...</div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <label for="limit" class="small text-muted">Hiển thị</label>
                    <select id="limit" class="form-select form-select-sm" style="width: 90px;">
                        <option value="6" selected>6</option>
                        <option value="9">9</option>
                        <option value="12">12</option>
                    </select>
                </div>
            </div>

            <div class="row" id="product-list">
                <div class="col-12">
                    <div class="loading-box">Đang tải sản phẩm...</div>
                </div>
            </div>

            <div class="pagination-wrap">
                <nav>
                    <ul class="pagination mb-0" id="pagination"></ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="footer">
    © 2026 Shop thú cưng
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
let currentPage = 1;
let currentCategory = "";
let totalPages = 1;

$(document).ready(function () {
    loadCategories();
    loadProducts();

    $("#btnFilter").on("click", function () {
        currentPage = 1;
        loadProducts();
    });

    $("#btnReset").on("click", function () {
        $("#search").val("");
        $("#minPrice").val("");
        $("#maxPrice").val("");
        $("#limit").val("6");
        currentCategory = "";
        currentPage = 1;
        loadCategories();
        loadProducts();
    });

    $("#search").on("keyup", function (e) {
        if (e.key === "Enter") {
            currentPage = 1;
            loadProducts();
        }
    });

    $("#limit").on("change", function () {
        currentPage = 1;
        loadProducts();
    });

    $("#minPrice, #maxPrice").on("keyup", function (e) {
        if (e.key === "Enter") {
            currentPage = 1;
            loadProducts();
        }
    });
});

function loadCategories() {
    $.getJSON("get_categories.php", function (response) {
        if (response.error) {
            $("#category-list").html("<p class='text-danger'>Không tải được danh mục</p>");
            return;
        }

        renderCategories(response.categories);
    }).fail(function (xhr) {
        console.log("Lỗi categories:", xhr.responseText);
        $("#category-list").html("<p class='text-danger'>Không tải được danh mục</p>");
    });
}

function loadProducts() {
    $("#product-list").html(`
        <div class="col-12">
            <div class="loading-box">Đang tải sản phẩm...</div>
        </div>
    `);

    $.getJSON("get_products.php", {
        page: currentPage,
        limit: $("#limit").val(),
        keyword: $("#search").val(),
        category: currentCategory,
        minPrice: $("#minPrice").val(),
        maxPrice: $("#maxPrice").val()
    }, function (response) {
        if (response.error) {
            $("#product-list").html(`
                <div class="col-12">
                    <p class="text-danger">Lỗi: ${response.message}</p>
                </div>
            `);
            return;
        }

        totalPages = response.pagination.totalPages;

        renderProducts(response.products);
        renderPagination(response.pagination.page, response.pagination.totalPages);
        renderSummary(response.pagination.page, response.pagination.limit, response.pagination.total);
    }).fail(function (xhr) {
        console.log("Lỗi products:", xhr.responseText);
        $("#product-list").html(`
            <div class="col-12">
                <p class="text-danger">Không tải được dữ liệu sản phẩm</p>
            </div>
        `);
    });
}

function renderCategories(categories) {
    let html = `<div class="category-item ${currentCategory === "" ? "active" : ""}" data-value="">Tất cả</div>`;

    categories.forEach(c => {
        html += `<div class="category-item ${currentCategory === c.CategoryName ? "active" : ""}" data-value="${escapeHtml(c.CategoryName)}">${escapeHtml(c.CategoryName)}</div>`;
    });

    $("#category-list").html(html);

    $(".category-item").off("click").on("click", function () {
        currentCategory = $(this).data("value");
        currentPage = 1;
        loadCategories();
        loadProducts();
    });
}

function renderProducts(products) {
    let html = "";

    if (!products || products.length === 0) {
        html = `
            <div class="col-12">
                <div class="loading-box">Không có sản phẩm phù hợp</div>
            </div>
        `;
        $("#product-list").html(html);
        return;
    }

    products.forEach(p => {
        let price = parseFloat(p.Price);
        let finalPrice = price;

        if (parseInt(p.IsPromotion) === 1) {
            finalPrice = price - (price * parseFloat(p.DiscountPercent) / 100);
        }

        html += `
        <div class="col-md-6 col-xl-4 mb-4">
            <div class="card product-card position-relative">
                ${parseInt(p.IsPromotion) === 1 ? `<div class="badge-sale">-${parseInt(p.DiscountPercent)}%</div>` : ""}

                <div class="product-thumb">🐾</div>

                <div class="card-body">
                    <h5 class="mb-1">${escapeHtml(p.Name)}</h5>
                    <div class="product-meta mb-2">${escapeHtml(p.CategoryName)}</div>

                    <div class="mb-2">
                        ${
                            parseInt(p.IsPromotion) === 1
                            ? `
                                <span class="old-price">${formatPrice(price)} đ</span><br>
                                <span class="price">${formatPrice(finalPrice)} đ</span>
                              `
                            : `<span class="price">${formatPrice(price)} đ</span>`
                        }
                    </div>

                    <div class="product-meta mb-3">📦 Còn lại: ${parseInt(p.Stock)}</div>

                    <button class="btn btn-primary w-100">Thêm vào giỏ</button>
                </div>
            </div>
        </div>
        `;
    });

    $("#product-list").html(html);
}

function renderPagination(page, totalPages) {

    // 👉 Nếu chỉ có 1 trang vẫn hiển thị (để test)
    if (totalPages <= 1) {
        $("#pagination").html(`
            <li class="page-item active">
                <a class="page-link">1</a>
            </li>
        `);
        return;
    }

    let html = "";

    html += `
        <li class="page-item ${page <= 1 ? "disabled" : ""}">
            <a class="page-link" href="#" data-page="${page - 1}">Trước</a>
        </li>
    `;

    let start = Math.max(1, page - 2);
    let end = Math.min(totalPages, page + 2);

    for (let i = start; i <= end; i++) {
        html += `
            <li class="page-item ${i === page ? "active" : ""}">
                <a class="page-link" href="#" data-page="${i}">${i}</a>
            </li>
        `;
    }

    html += `
        <li class="page-item ${page >= totalPages ? "disabled" : ""}">
            <a class="page-link" href="#" data-page="${page + 1}">Sau</a>
        </li>
    `;

    $("#pagination").html(html);

    $("#pagination .page-link").off("click").on("click", function (e) {
        e.preventDefault();

        let selectedPage = parseInt($(this).data("page"));
        if (!selectedPage || selectedPage < 1 || selectedPage > totalPages || selectedPage === currentPage) {
            return;
        }

        currentPage = selectedPage;
        loadProducts();
    });
}

function renderSummary(page, limit, total) {
    let start = total === 0 ? 0 : ((page - 1) * limit + 1);
    let end = Math.min(page * limit, total);

    $("#product-summary").text(`Hiển thị ${start} - ${end} / ${total} sản phẩm`);
}

function formatPrice(price) {
    return Number(price).toLocaleString("vi-VN");
}

function escapeHtml(text) {
    return $('<div>').text(text || '').html();
}
</script>

</body>
</html>