<?php
// 配置数据库连接信息
$servername = "localhost";
$username = "madejj_online";
$password = "fC74NajnZ3";
$dbname = "kincton_auth";

// 连接数据库
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("数据库连接失败：" . $conn->connect_error);
}

// 查询所有商品
$sql = "SELECT id, name, price, description, image, created_at FROM products ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<style>
  /* 仅作用于商品列表和商品项，避免全局影响 */
  .product-list { display: flex; flex-wrap: wrap; gap: 20px; }
  .product { background: #fff; border: 1px solid #ddd; border-radius: 8px; padding: 15px; width: 280px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
  .product img { width: 100%; height: 180px; object-fit: cover; border-radius: 5px; }
  .product h3 { margin: 10px 0 5px; font-size: 1.2em; }
  .product p { margin: 5px 0; color: #555; }
  .product .price { color: #e65c00; font-weight: bold; font-size: 1.1em; }
</style>

<h2>商品展示</h2>
<div class="product-list">
<?php
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo '<div class="product">';
        echo '<img src="' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['name']) . '" />';
        echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
        echo '<p class="price">价格：$' . number_format($row['price'], 2) . '</p>';
        echo '<p>' . nl2br(htmlspecialchars($row['description'])) . '</p>';
        echo '</div>';
    }
} else {
    echo "<p>暂无商品。</p>";
}
$conn->close();
?>
</div>
