<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>PET SHOP - Products</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="indexstyle/img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Roboto:wght@700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="indexstyle/lib/flaticon/font/flaticon.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="indexstyle/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="indexstyle/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="indexstyle/css/style.css" rel="stylesheet">

    <style>
    :root {
        --primary: #7AB730;
        --secondary: #FFD33C;
        --light: #F3F3F3;
        --dark: #212121;
        --gradient: linear-gradient(135deg, var(--primary), var(--secondary));
    }

    /* Enhanced Product Styles */
    .page-header {
        background: url('https://images.unsplash.com/photo-1548199973-03cce0bbc87b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80') center center/cover no-repeat;
        padding: 80px 0 60px;
        position: relative;
        margin-bottom: 50px;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.6);
    }

    .page-header-content {
        position: relative;
        z-index: 1;
    }

    .breadcrumb-item a {
        color: var(--light);
        text-decoration: none;
        transition: all 0.3s;
    }

    .breadcrumb-item a:hover {
        color: var(--secondary);
    }

    .product-filters {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 30px;
    }

    .filter-title {
        font-weight: 600;
        margin-bottom: 15px;
        color: var(--dark);
        border-bottom: 2px solid var(--primary);
        padding-bottom: 8px;
    }

    .filter-group {
        margin-bottom: 20px;
    }

    .filter-checkbox {
        margin-right: 8px;
    }

    .filter-label {
        cursor: pointer;
        display: flex;
        align-items: center;
        margin-bottom: 8px;
        transition: all 0.3s;
    }

    .filter-label:hover {
        color: var(--primary);
    }

    .product-item {
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        height: 100%;
        border: none;
    }

    .product-item:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    .product-img {
        position: relative;
        overflow: hidden;
        height: 250px;
    }

    .product-img img {
        transition: all 0.5s ease;
        height: 100%;
        width: 100%;
        object-fit: cover;
    }

    .product-item:hover .product-img img {
        transform: scale(1.1);
    }

    .product-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        background: linear-gradient(to top, rgba(122, 183, 48, 0.8), transparent);
        padding: 20px;
        opacity: 0;
        transition: all 0.5s ease;
        color: white;
    }

    .product-item:hover .product-overlay {
        opacity: 1;
    }

    .product-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: var(--primary);
        color: white;
        padding: 5px 15px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
    }

    .product-content {
        padding: 20px;
    }

    .product-title {
        font-weight: 700;
        margin-bottom: 10px;
        color: var(--dark);
        text-decoration: none;
        transition: all 0.3s;
    }

    .product-title:hover {
        color: var(--primary);
    }

    .product-meta {
        font-size: 14px;
        color: #6c757d;
        margin-bottom: 15px;
    }

    .product-meta span {
        display: block;
        margin-bottom: 5px;
    }

    .product-btn {
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 30px;
        padding: 10px 25px;
        font-weight: 600;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .product-btn:hover {
        background: var(--dark);
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .product-btn i {
        margin-right: 8px;
    }

    .pagination-container {
        margin-top: 50px;
    }

    .page-link {
        color: var(--dark);
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
        margin: 0 5px;
        font-weight: 600;
    }

    .page-item.active .page-link {
        background: var(--primary);
        color: white;
    }

    .page-link:hover {
        color: var(--primary);
        background: var(--light);
    }

    .results-sorting {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding: 15px 20px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .sort-select {
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 8px 15px;
        font-size: 14px;
    }

    .no-products {
        text-align: center;
        padding: 50px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .loading-spinner {
        display: none;
        text-align: center;
        padding: 30px;
    }

    @media (max-width: 768px) {
        .results-sorting {
            flex-direction: column;
            align-items: flex-start;
        }

        .sort-select {
            margin-top: 10px;
            width: 100%;
        }
    }
    </style>
</head>

<body>

    <!-- Navbar Start -->
    <?php
    include('usernav.php');
    ?>
    <!-- Navbar End -->

    <!-- Page Header Start -->
    <div class="container-fluid page-header mb-5">
        <div class="container page-header-content">
            <div class="border-start border-5 border-light ps-4 mb-4" style="max-width: 600px;">
                <h6 class="text-light text-uppercase">Premium Products</h6>
                <h1 class="display-5 text-uppercase text-white mb-0">Everything Your Pet Needs</h1>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="cust_home.php" class="text-light">Home</a></li>
                    <li class="breadcrumb-item active text-warning" aria-current="page">Products</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Products Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row">
                <!-- Filters Sidebar -->
                <div class="col-lg-3">
                    <form id="filterForm" method="GET">
                        <div class="product-filters mb-5">
                            <h5 class="filter-title">Filter By</h5>

                            <div class="filter-group">
                                <h6 class="text-dark mb-3">Categories</h6>
                                <?php
                                include('connection.php');
                                $categorySql = "SELECT * FROM tblcategory";
                                $categoryResult = mysqli_query($conn, $categorySql);
                                while ($category = mysqli_fetch_array($categoryResult)) {
                                ?>
                                <div class="form-check">
                                    <input class="form-check-input filter-checkbox category-filter" type="checkbox"
                                        name="category[]" value="<?php echo $category['category_id']; ?>"
                                        id="category<?php echo $category['category_id']; ?>"
                                        <?php echo (isset($_GET['category']) && in_array($category['category_id'], $_GET['category'])) ? 'checked' : ''; ?>>
                                    <label class="form-check-label filter-label"
                                        for="category<?php echo $category['category_id']; ?>">
                                        <?php echo $category['categoryname']; ?>
                                    </label>
                                </div>
                                <?php } ?>
                            </div>

                            <div class="filter-group">
                                <h6 class="text-dark mb-3">Pet Type</h6>
                                <?php
                                $petSql = "SELECT * FROM tblpet";
                                $petResult = mysqli_query($conn, $petSql);
                                while ($pet = mysqli_fetch_array($petResult)) {
                                ?>
                                <div class="form-check">
                                    <input class="form-check-input filter-checkbox pet-filter" type="checkbox"
                                        name="pet[]" value="<?php echo $pet['pet_id']; ?>"
                                        id="pet<?php echo $pet['pet_id']; ?>"
                                        <?php echo (isset($_GET['pet']) && in_array($pet['pet_id'], $_GET['pet'])) ? 'checked' : ''; ?>>
                                    <label class="form-check-label filter-label" for="pet<?php echo $pet['pet_id']; ?>">
                                        <?php echo $pet['petname']; ?>
                                    </label>
                                </div>
                                <?php } ?>
                            </div>

                            <div class="filter-group">
                                <h6 class="text-dark mb-3">Price Range</h6>
                                <?php
                                // Get min and max prices from the database
                                $priceSql = "SELECT MIN(price) as min_price, MAX(price) as max_price FROM tblproductsize";
                                $priceResult = mysqli_query($conn, $priceSql);
                                $priceData = mysqli_fetch_assoc($priceResult);
                                $minPrice = $priceData['min_price'];
                                $maxPrice = $priceData['max_price'];
                                
                                // Get current price filter values
                                $currentMin = isset($_GET['min_price']) ? $_GET['min_price'] : $minPrice;
                                $currentMax = isset($_GET['max_price']) ? $_GET['max_price'] : $maxPrice;
                                ?>
                                <div class="mb-2">
                                    <label for="minPrice" class="form-label">Min Price: ₹<span
                                            id="minPriceValue"><?php echo $currentMin; ?></span></label>
                                    <input type="range" class="form-range" id="minPrice" name="min_price"
                                        min="<?php echo $minPrice; ?>" max="<?php echo $maxPrice; ?>"
                                        value="<?php echo $currentMin; ?>">
                                </div>
                                <div>
                                    <label for="maxPrice" class="form-label">Max Price: ₹<span
                                            id="maxPriceValue"><?php echo $currentMax; ?></span></label>
                                    <input type="range" class="form-range" id="maxPrice" name="max_price"
                                        min="<?php echo $minPrice; ?>" max="<?php echo $maxPrice; ?>"
                                        value="<?php echo $currentMax; ?>">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mt-3">Apply Filters</button>
                            <a href="cust_product.php" class="btn btn-outline-secondary w-100 mt-2">Reset Filters</a>
                        </div>
                    </form>

                    <div class="product-filters">
                        <h5 class="filter-title">Special Offer</h5>
                        <div class="text-center">
                         
                            <h6 class="font-weight-semi-bold">Premium Pet Food</h6>
                            <p class="mb-3">Get 20% off on all premium pet food products</p>
                            <a href="" class="btn btn-sm btn-outline-primary">Shop Now</a>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="col-lg-9">
                    <div class="results-sorting">
                        <div class="results-count">
                            <?php
                            // Count total products based on filters
                            $countSql = "SELECT COUNT(DISTINCT pr.productid) as total 
                                         FROM tblproduct pr 
                                         JOIN tblbrand br ON pr.brand_id=br.brand_id
                                         JOIN tblcategory ca ON pr.category_id = ca.category_id
                                         JOIN tblpet pt ON pr.pet_id=pt.pet_id
                                         JOIN tblsubcategory sc ON pr.subcategoryid= sc.subcategoryid
                                         JOIN tblproductsize ps ON pr.productid = ps.productid
                                         WHERE 1=1";
                            
                            // Add filters to the query if they are set
                            if (isset($_GET['category']) && !empty($_GET['category'])) {
                                $categoryIds = implode(",", $_GET['category']);
                                $countSql .= " AND pr.category_id IN ($categoryIds)";
                            }
                            
                            if (isset($_GET['pet']) && !empty($_GET['pet'])) {
                                $petIds = implode(",", $_GET['pet']);
                                $countSql .= " AND pr.pet_id IN ($petIds)";
                            }
                            
                            if (isset($_GET['min_price']) && isset($_GET['max_price'])) {
                                $minPrice = $_GET['min_price'];
                                $maxPrice = $_GET['max_price'];
                                $countSql .= " AND ps.price BETWEEN $minPrice AND $maxPrice";
                            }
                            
                            $countResult = mysqli_query($conn, $countSql);
                            $countData = mysqli_fetch_assoc($countResult);
                            $totalProducts = $countData['total'];
                            ?>
                            Showing <strong><?php echo $totalProducts; ?></strong> products
                        </div>

                    </div>

                    <div class="loading-spinner" id="loadingSpinner">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Loading products...</p>
                    </div>

                    <div class="row g-4" id="productContainer">
                        <?php
                        // Build the main product query with filters
                        $sql = "SELECT DISTINCT pr.*, br.brandname, ca.categoryname, pt.petname, sc.subcategoryname,
                                (SELECT MIN(price) FROM tblproductsize WHERE productid = pr.productid) as min_price
                                FROM tblproduct pr 
                                JOIN tblbrand br ON pr.brand_id=br.brand_id
                                JOIN tblcategory ca ON pr.category_id = ca.category_id
                                JOIN tblpet pt ON pr.pet_id=pt.pet_id
                                JOIN tblsubcategory sc ON pr.subcategoryid= sc.subcategoryid
                                JOIN tblproductsize ps ON pr.productid = ps.productid
                                WHERE 1=1";
                        
                        // Add filters to the query if they are set
                        if (isset($_GET['category']) && !empty($_GET['category'])) {
                            $categoryIds = implode(",", $_GET['category']);
                            $sql .= " AND pr.category_id IN ($categoryIds)";
                        }
                        
                        if (isset($_GET['pet']) && !empty($_GET['pet'])) {
                            $petIds = implode(",", $_GET['pet']);
                            $sql .= " AND pr.pet_id IN ($petIds)";
                        }
                        
                        if (isset($_GET['min_price']) && isset($_GET['max_price'])) {
                            $minPrice = $_GET['min_price'];
                            $maxPrice = $_GET['max_price'];
                            $sql .= " AND ps.price BETWEEN $minPrice AND $maxPrice";
                        }
                        
                        // Add sorting
                        if (isset($_GET['sort'])) {
                            switch ($_GET['sort']) {
                                case 'price_low':
                                    $sql .= " ORDER BY min_price ASC";
                                    break;
                                case 'price_high':
                                    $sql .= " ORDER BY min_price DESC";
                                    break;
                                case 'newest':
                                    $sql .= " ORDER BY pr.productid DESC";
                                    break;
                                default:
                                    $sql .= " ORDER BY pr.productid ASC";
                            }
                        } else {
                            $sql .= " ORDER BY pr.productid ASC";
                        }
                        
                        $result = mysqli_query($conn, $sql);
                        $productCount = mysqli_num_rows($result);
                        
                        if ($productCount > 0) {
                            while ($row = mysqli_fetch_array($result)) {
                                // Get the minimum price for this product
                                $priceSql = "SELECT MIN(price) as min_price FROM tblproductsize WHERE productid = " . $row['productid'];
                                $priceResult = mysqli_query($conn, $priceSql);
                                $priceData = mysqli_fetch_assoc($priceResult);
                                $minPrice = $priceData['min_price'];
                        ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="product-item bg-light rounded">
                                <div class="product-img position-relative overflow-hidden">
                                    <img class="img-fluid w-100" src="<?php echo $row['image']; ?>"
                                        alt="<?php echo $row['productname']; ?>">
                                    <div class="product-overlay">
                                        <div class="d-flex align-items-center justify-content-center">
                                            <button class="btn btn-sm btn-light mx-1">
                                                <i class="bi bi-heart"></i>
                                            </button>
                                            <button class="btn btn-sm btn-light mx-1">
                                                <i class="bi bi-cart"></i>
                                            </button>
                                            <button class="btn btn-sm btn-light mx-1"
                                                onclick="window.location.href='cust_productdetails.php?id=<?php echo $row['productid']; ?>'">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="product-badge">
                                        <?php echo $row['categoryname']; ?>
                                    </div>
                                </div>
                                <div class="product-content">
                                    <a class="product-title d-block h5 mb-2"
                                        href="cust_productdetails.php?id=<?php echo $row['productid']; ?>">
                                        <?php echo $row['productname']; ?>
                                    </a>
                                    <div class="product-meta">
                                        <span><i class="bi bi-tag me-1"></i>Brand:
                                            <?php echo $row['brandname']; ?></span>
                                        <span><i class="bi bi-heart me-1"></i>For: <?php echo $row['petname']; ?></span>
                                        <span><i class="bi bi-currency-rupee me-1"></i>From:
                                            ₹<?php echo $minPrice; ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button class="product-btn"
                                            onclick="window.location.href='cust_productdetails.php?id=<?php echo $row['productid']; ?>'">
                                            View Details
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php 
                            }
                        } else {
                            echo '<div class="col-12"><div class="no-products"><h4>No products found matching your filters</h4><p>Try adjusting your filters or search criteria.</p></div></div>';
                        }
                        ?>
                    </div>

                    <!-- Pagination would go here -->
                </div>
            </div>
        </div>
    </div>
    <!-- Products End -->

    <!-- Footer Start -->
    <?php
    include('indexfooter.php');
    ?>
    <!-- Footer End -->

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="indexstyle/lib/easing/easing.min.js"></script>
    <script src="indexstyle/lib/waypoints/waypoints.min.js"></script>
    <script src="indexstyle/lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="indexstyle/js/main.js"></script>

    <script>
    // Update price range values in real-time
    document.addEventListener('DOMContentLoaded', function() {
        const minPriceSlider = document.getElementById('minPrice');
        const maxPriceSlider = document.getElementById('maxPrice');
        const minPriceValue = document.getElementById('minPriceValue');
        const maxPriceValue = document.getElementById('maxPriceValue');

        if (minPriceSlider && maxPriceSlider) {
            minPriceSlider.addEventListener('input', function() {
                minPriceValue.textContent = this.value;
                // Ensure min price doesn't exceed max price
                if (parseInt(this.value) > parseInt(maxPriceSlider.value)) {
                    maxPriceSlider.value = this.value;
                    maxPriceValue.textContent = this.value;
                }
            });

            maxPriceSlider.addEventListener('input', function() {
                maxPriceValue.textContent = this.value;
                // Ensure max price doesn't go below min price
                if (parseInt(this.value) < parseInt(minPriceSlider.value)) {
                    minPriceSlider.value = this.value;
                    minPriceValue.textContent = this.value;
                }
            });
        }

        // Sort select change handler
        const sortSelect = document.getElementById('sortSelect');
        if (sortSelect) {
            sortSelect.addEventListener('change', function() {
                // Add sort parameter to URL and submit form
                const form = document.getElementById('filterForm');
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'sort';
                input.value = this.value;
                form.appendChild(input);
                form.submit();
            });
        }

        // Auto-submit filters when changed (optional)
        const filterCheckboxes = document.querySelectorAll('.filter-checkbox');
        filterCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                document.getElementById('filterForm').submit();
            });
        });
    });
    </script>
</body>

</html>