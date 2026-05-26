<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-sidebar: #0a0a0a;
            --bg-hover: #1f1f1f;
            --accent-color: #e63946; 
            --text-main: #ffffff;
            --text-muted: #888888;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', -apple-system, sans-serif;
  
        }
        .image-container {
            overflow: ;
            height: 240px;
        }
        /* Sidebar Container */
        .sidebar {
            width: 260px;
            height: 100vh;
            background-color: var(--bg-sidebar);
            color: var(--text-main);
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0;
            top: 0;
            padding: 20px 0;
        }

        /* Brand/Logo Section */
        .brand-section {
            padding: 0 25px 40px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            color: var(--accent-color);
            font-size: 24px;
        }

        .brand-name {
            font-weight: 700;
            font-size: 20px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Navigation List */
        .nav-list {
            list-style: none;
            padding: 0;
            margin: 0;
            flex-grow: 1;
        }

        .nav-item {
            margin: 4px 15px;
        }

        .nav-link {
            text-decoration: none;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            padding: 12px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 15px;
        }

        .nav-link i {
            width: 25px;
            font-size: 18px;
            margin-right: 15px;
        }

        /* Hover and Active States */
        .nav-link:hover {
            background-color: var(--bg-hover);
            color: var(--text-main);
        }

        /* Emulating the "Dashboard" selected look in your image */
        .nav-item.active .nav-link {
            background-color: var(--bg-hover);
            color: var(--text-main);
        }

        /* Footer Section (Copyright & Support) */
        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid #222;
        }

        .support-btn {
            background: #151515;
            border: 1px solid #333;
            color: white;
            padding: 10px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .version-info {
            font-size: 11px;
            color: #444;
            line-height: 1.5;
        }
    </style>
</head>
<body>
<div class="image-container">
            <img src="uploads/f558db44-423f-4b20-98e9-a12ff6be97b9.png" alt="background">
        </div>
    <nav class="sidebar">
        <div class="brand-section">
            <i class="fas fa-bolt brand-logo"></i>
            <span class="brand-name">SHOETAKELS</span>
        </div>

        <ul class="nav-list">
            <li class="nav-item active">
                <a href="staffhome.php" class="nav-link">
                    <i class="fas fa-th-large"></i> STAFFHOMEPAGE
                </a>
            </li>
            <li class="nav-item">
                <a href="transaction.php" class="nav-link">
                    <i class="fas fa-exchange-alt"></i> TRANSACTION
                </a>
            </li>
            <li class="nav-item">
                <a href="products.php" class="nav-link">
                    <i class="fas fa-box"></i> PRODUCTS
                </a>
            </li>
            <li class="nav-item" style="margin-top: 20px;">
             <a href="login.php" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i> LOGOUT
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <a href="#" class="support-btn">
                <span><i class="far fa-question-circle"></i> Support</span>
                <i class="fas fa-chevron-right" style="font-size: 10px;"></i>
            </a>
            <div class="version-info">
                SHOETAKELS ® 2026<br>
                v. 1.002
            </div>
        </div>
    </nav>

   <!--- <div style="margin-left: 260px; padding: 40px;">
        <h1>Welcome to the Shop</h1>
        <p>Your content will now appear to the right of the sidebar.</p>
    </div> -->

</body>
</html>