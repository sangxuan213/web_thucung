<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Shop sản phẩm</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f5f5fa;
    font-family: 'Segoe UI', sans-serif;
}

/* HEADER */
.header {
    background: #1a94ff;
    color: white;
    padding: 10px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    font-weight: bold;
    font-size: 18px;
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

/* SIDEBAR */
.sidebar {
    background: white;
    padding: 15px;
    border-radius: 8px;
}

.category-item {
    padding: 8px;
    cursor: pointer;
    border-radius: 5px;
}

.category-item:hover {
    background: #e6f2ff;
    color: #1a94ff;
}

.category-item.active {
    background: #dbeafe;
    font-weight: bold;
}

/* PRODUCT */
.product-card {
    border-radius: 10px;
    height: 100%;
}

.product-card:hover {
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.badge-sale {
    position: absolute;
    top: 10px;
    left: 10px;
    background: red;
    color: white;
    padding: 3px 8px;
    border-radius: 5px;
}

.price {
    color: #ff424e;
    font-weight: bold;
}

.old-price {
    text-decoration: line-through;
    color: gray;
    font-size: 13px;
}

/* FOOTER */
.footer {
    margin-top: 40px;
    background: #0b74e5;
    color: white;
    text-align: center;
    padding: 20px;
}
/* Thêm CSS cho ảnh sản phẩm */
.card-img-top {
    height: 200px;
    object-fit: cover; /* Giữ tỷ lệ ảnh, cắt phần thừa để lấp đầy khung */
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
}
</style>
</head>

<body>

<!-- HEADER -->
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

<div class="container mt-3">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-3">
            <div class="sidebar">

                <h6>Danh mục</h6>
                <div id="category-list"></div>

                <hr>

                <input type="text" id="search" class="form-control mb-2" placeholder="🔍 Tìm sản phẩm...">

                <h6 class="mt-3">Lọc theo giá</h6>
                <input type="number" id="minPrice" class="form-control mb-2" placeholder="Giá từ">
                <input type="number" id="maxPrice" class="form-control" placeholder="Đến">

            </div>
        </div>

        <!-- PRODUCTS -->
        <div class="col-md-9">
            <div class="row" id="product-list"></div>
            <div id="pagination-container" class="mt-4"></div>
        </div>

    </div>
</div>

<!-- FOOTER -->
<div class="footer">
    © 2026 Shop thú cưng
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
let allProducts = [];
let filteredProducts = []; // Mảng chứa sản phẩm sau khi lọc để phân trang
let currentCategory = "";

// Cấu hình phân trang
let currentPage = 1;
let itemsPerPage = 6; // Số sản phẩm hiển thị trên 1 trang

$(document).ready(function () {
    loadData();

    $("#search").on("keyup", filterProducts);
    $("#minPrice, #maxPrice").on("input", filterProducts);
});

function loadData() {
    $.get("get_products.php", function (data) {
        allProducts = JSON.parse(data);
        filteredProducts = allProducts; // Ban đầu hiển thị tất cả
        
        renderCategories(allProducts);
        filterProducts(); // Gọi để khởi tạo phân trang
    });
}

function renderCategories(products) {
    let categories = [...new Set(products.map(p => p.CategoryName))];
    let html = `<div class="category-item active" data-value="">Tất cả</div>`;

    categories.forEach(c => {
        html += `<div class="category-item" data-value="${c}">${c}</div>`;
    });

    $("#category-list").html(html);

    $(".category-item").click(function () {
        $(".category-item").removeClass("active");
        $(this).addClass("active");

        currentCategory = $(this).data("value");
        filterProducts();
    });
}

function filterProducts() {
    let keyword = $("#search").val().toLowerCase();
    let min = parseFloat($("#minPrice").val()) || 0;
    let max = parseFloat($("#maxPrice").val()) || Infinity;

    filteredProducts = allProducts.filter(p => {
        let price = parseFloat(p.Price);

        if (p.IsPromotion == 1) {
            price = price - (price * p.DiscountPercent / 100);
        }

        return (
            p.Name.toLowerCase().includes(keyword) &&
            (currentCategory === "" || p.CategoryName === currentCategory) &&
            price >= min &&
            price <= max
        );
    });

    // Reset về trang 1 mỗi khi có điều kiện lọc mới
    currentPage = 1; 
    renderProducts();
    renderPagination();
}

function renderProducts() {
    // Logic tính toán phần tử cho trang hiện tại
    let startIndex = (currentPage - 1) * itemsPerPage;
    let endIndex = startIndex + itemsPerPage;
    let paginatedItems = filteredProducts.slice(startIndex, endIndex);

    let html = "";

    if (paginatedItems.length === 0) {
        html = `<p class="text-center w-100">Không có sản phẩm phù hợp</p>`;
    }

    paginatedItems.forEach(p => {
        let price = parseFloat(p.Price);
        let finalPrice = price;
        console.log(p.ImageURL);
        let anh='';
        if(p.ImageURL==null ){
            anh="Images/noimage.jpg"
        } else {
            anh="Images/"+p.ImageURL
        }
        if (p.IsPromotion == 1) {
            finalPrice = price - (price * p.DiscountPercent / 100);
        }

        html += `
        <div class="col-md-4 mb-3">
            <div class="card product-card position-relative">
                ${p.IsPromotion == 1 ? `<div class="badge-sale">-${p.DiscountPercent}%</div>` : ""}
                <img src="${anh}" class="card-img-top" alt="NO IMAGE">
                <div class="card-body">
                    <div>
                        <h6>${p.Name}</h6>
                        <small>${p.CategoryName}</small>
                        <div class="mt-2">
                        ${
                            p.IsPromotion == 1 ?
                            `<span class="old-price">${price.toLocaleString()} đ</span><br>
                             <span class="price">${finalPrice.toLocaleString()} đ</span>`
                            :
                            `<span class="price">${price.toLocaleString()} đ</span>`
                        }
                        </div>
                        <small>📦 ${p.Stock}</small>
                    </div>
                    <button class="btn btn-primary btn-sm mt-2 w-100">
                        Thêm vào giỏ
                    </button>
                </div>
            </div>
        </div>
        `;
    });

    $("#product-list").html(html);
}

// Hàm render thanh điều hướng phân trang (Dùng style của Bootstrap 5)
function renderPagination() {
    let totalPages = Math.ceil(filteredProducts.length / itemsPerPage);
    let html = "";

    if (totalPages <= 1) {
        $("#pagination-container").html("");
        return; // Không hiển thị phân trang nếu chỉ có 1 trang hoặc không có dữ liệu
    }

    html += `<nav><ul class="pagination justify-content-center">`;

    // Nút "Trước"
    html += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
               <a class="page-link" href="javascript:void(0)" onclick="changePage(${currentPage - 1})">Trước</a>
             </li>`;

    // Các nút số trang
    for (let i = 1; i <= totalPages; i++) {
        html += `<li class="page-item ${currentPage === i ? 'active' : ''}">
                   <a class="page-link" href="javascript:void(0)" onclick="changePage(${i})">${i}</a>
                 </li>`;
    }

    // Nút "Sau"
    html += `<li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
               <a class="page-link" href="javascript:void(0)" onclick="changePage(${currentPage + 1})">Sau</a>
             </li>`;

    html += `</ul></nav>`;

    $("#pagination-container").html(html);
}

// Xử lý sự kiện khi bấm chuyển trang
function changePage(page) {
    let totalPages = Math.ceil(filteredProducts.length / itemsPerPage);
    if (page < 1 || page > totalPages) return; // Chặn những trang không hợp lệ
    
    currentPage = page;
    renderProducts();
    renderPagination();
    
    // Tuỳ chọn: Cuộn lên đầu danh sách sản phẩm khi chuyển trang
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>

</body>
</html>