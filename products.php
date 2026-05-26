<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-sidebar: #000000;
            --bg-body: #0a0a0a;
            --bg-card: #141414;
            --bg-hover: #1f1f1f;
            --accent-color: #e63946;
            --accent-hover: #ff4d5a;
            --text-main: #ffffff;
            --text-muted: #888888;
            --border-color: #1a1a1a;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: 260px;
            height: 100vh;
            background-color: var(--bg-sidebar);
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0;
            top: 0;
            padding: 20px 0;
            border-right: 1px solid var(--border-color);
            z-index: 100;
        }

        .brand-section {
            padding: 10px 25px 40px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo { color: var(--accent-color); font-size: 28px; }
        .brand-name { font-weight: 800; font-size: 20px; letter-spacing: 2px; text-transform: uppercase; }

        .nav-list { list-style: none; padding: 0; margin: 0; flex-grow: 1; }
        .nav-item { margin: 4px 15px; }
        .nav-link {
            text-decoration: none;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            padding: 12px 15px;
            border-radius: 10px;
            transition: all 0.2s ease;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .nav-link i { width: 25px; font-size: 18px; margin-right: 12px; }
        .nav-link:hover, .nav-item.active .nav-link {
            background-color: var(--bg-hover);
            color: var(--text-main);
        }
        
        .nav-item.active .nav-link {
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            border-left: 3px solid var(--accent-color);
            border-radius: 4px 10px 10px 4px;
        }

        .sidebar-footer { padding: 20px; border-top: 1px solid var(--border-color); }
        .support-btn {
            background: #111;
            border: 1px solid #222;
            color: white;
            padding: 12px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-decoration: none;
            font-size: 13px;
            transition: 0.3s;
        }
        .support-btn:hover { background: #1a1a1a; border-color: #333; }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: 260px;
            padding: 50px;
            width: calc(100% - 260px);
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 50px;
            position: relative; /* Anchor the search results */
        }

        .main-content h1 {
            text-transform: uppercase;
            letter-spacing: 4px;
            font-size: 22px;
            border-left: 4px solid var(--accent-color);
            padding-left: 20px;
            margin: 0;
            font-weight: 800;
        }

        /* --- SEARCH BAR --- */
        #search {
            background: #141414;
            border: 1px solid #222;
            color: #fff;
            padding: 12px 20px;
            border-radius: 30px;
            width: 300px;
            outline: none;
            transition: 0.3s;
            font-family: inherit;
        }

        #search:focus {
            border-color: var(--accent-color);
            width: 350px;
            box-shadow: 0 0 15px rgba(230, 57, 70, 0.2);
        }

        /* --- SEARCH RESULT DROPDOWN --- */
        #result {
            position: absolute;
            top: 55px; /* Sit right below the input */
            right: 0;
            width: 350px;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            z-index: 1000;
            max-height: 400px;
            overflow-y: auto;
            display: none; /* Hidden by default */
        }

        .search-item {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            border-bottom: 1px solid var(--border-color);
            transition: 0.2s;
            cursor: pointer;
        }

        .search-item:hover { background: var(--bg-hover); }

        /* Small Image Fix */
        .search-item img {
            width: 10px;      /* Small specific size */
            height: 10px;     /* Small specific size */
            object-fit: cover; /* Ensures shoe isn't stretched */
            border-radius: 6px;
            margin-right: 12px;
            background: #222;
        }

        .search-item span {
            font-size: 14px;
            color: var(--text-main);
            font-weight: 600;
        }

        /* --- PRODUCT GRID --- */
        .product-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }

        .product-card {
            background-color: var(--bg-card);
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid var(--border-color);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-10px);
            border-color: #333;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .image-container {
            overflow: hidden;
            height: 240px;
        }

        .product-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-card:hover img { transform: scale(1.1); }

        .product-card .info { padding: 24px; }

        .product-card h2 {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
        }

        .product-card p {
            color: var(--text-muted);
            font-size: 14px;
            margin: 10px 0 20px;
            line-height: 1.5;
        }

        .add-to-cart-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background-color: var(--accent-color);
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .add-to-cart-btn:hover {
            background-color: var(--accent-hover);
            box-shadow: 0 5px 15px rgba(230, 57, 70, 0.4);
        }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="brand-section">
            <i class="fas fa-bolt brand-logo"></i>
            <span class="brand-name">SHOETAKELS</span>
        </div>

        <ul class="nav-list">
            <li class="nav-item">
                <a href="staffhome.php" class="nav-link"><i class="fas fa-th-large"></i> STAFFHOMEPAGE</a>
            </li>
            <li class="nav-item">
                <a href="transaction.php" class="nav-link"><i class="fas fa-exchange-alt"></i> TRANSACTION</a>
            </li>
            <li class="nav-item active">
                <a href="products.php" class="nav-link"><i class="fas fa-box"></i> PRODUCTS</a>
            </li>
            <li class="nav-item" style="margin-top: 20px;">
                <a href="login.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> LOGOUT</a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <a href="#" class="support-btn">
                <span><i class="far fa-question-circle"></i> Support</span>
                <i class="fas fa-chevron-right" style="font-size: 10px;"></i>
            </a>
            <div style="font-size: 11px; color: #444; margin-top: 15px; padding-left: 5px;">SHOETAKELS ® 2026<br>v. 1.002</div>
        </div>
    </nav>

    <main class="main-content">
        <div class="top-bar">
            <h1>Shop Collection</h1>
            <div style="position: relative;">
                <input type="text" id="search" placeholder="Search for your style..." onkeyup="searchData()">
                <div id="result"></div>
            </div>
        </div>
        
        <div class="product">
            <ul class="product-list">
                <li class="product-card">
                    <div class="image-container">
                        <img src="uploads/casual.jpg" alt="brown shoes">
                    </div>
                    <div class="info">
                        <h2>Leather Shoes</h2>
                        <p>Premium casual collection with hand-stitched details.</p>
                        <button class="add-to-cart-btn">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </div>
                </li>
                <li class="product-card">
                    <div class="image-container">
                        <img src="uploads/shos.webp" alt="rubber shoes">
                    </div>
                    <div class="info">
                        <h2>Rubber Shoes</h2>
                        <p>High-performance comfort designed for daily urban life.</p>
                        <button class="add-to-cart-btn">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </div>
                </li>
                <li class="product-card">
                    <div class="image-container">
                        <img src="uploads/OIP (1).jpg" alt="rubber jordan shoes">
                    </div>
                    <div class="info">
                        <h2>Rubber Jordan Shoes</h2>
                        <p>High-performance comfort designed for sports habits.</p>
                        <button class="add-to-cart-btn">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </div>
                    
                </li>
            </ul>
        </div>
    </main>

    <script>
    function searchData() {
    let input = document.getElementById("search").value;
    
    let productList = document.querySelector(".product-list");

    fetch("search.php?search=" + encodeURIComponent(input))
    .then(response => response.text())
    .then(data => {
        
        productList.innerHTML = data;
    });
}
    </script>
</body>
</html>