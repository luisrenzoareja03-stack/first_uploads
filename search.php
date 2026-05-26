<?php
include "base.php"; // database connection

if (isset($_GET['search'])) {

    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $sql = "SELECT * FROM products 
            WHERE product_name LIKE '%$search%' 
            OR description LIKE '%$search%'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        while ($row = mysqli_fetch_assoc($result)) {
            echo '
<li class="product-card">
    <div class="image-container">
        <img src="uploads/'.$row['image'].'" alt="">
    </div>
    <div class="info">
        <h2>'.$row['product_name'].'</h2>
        <p>'.$row['description'].'</p>
        <button class="add-to-cart-btn">
            <i class="fas fa-shopping-cart"></i> Add to Cart
        </button>
    </div>
</li>';
        }

    } else {
        echo "<p style='color:white;'>No products found.</p>";
    }
}
?>