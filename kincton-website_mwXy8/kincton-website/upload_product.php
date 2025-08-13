<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 配置数据库连接信息，改成你自己的
    $servername = "localhost";
    $username = "madejj_online";
    $password = "fC74NajnZ3";
    $dbname = "kincton_auth";

    // 获取并清理输入数据
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $description = trim($_POST['description']);

    // 文件上传设置
    $image = $_FILES['image'];
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $maxSize = 2 * 1024 * 1024; // 2MB

    // 验证文件类型
    if (!in_array($image['type'], $allowedTypes)) {
        die("只允许上传 JPG、PNG 或 GIF 图片");
    }

    // 验证文件大小
    if ($image['size'] > $maxSize) {
        die("图片大小不能超过2MB");
    }

    // 上传目录，确保有写权限
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // 生成唯一文件名
    $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
    $newFileName = uniqid('img_', true) . '.' . $ext;
    $uploadPath = $uploadDir . $newFileName;

    if (!move_uploaded_file($image['tmp_name'], $uploadPath)) {
        die("上传图片失败");
    }

    // 连接数据库
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("数据库连接失败：" . $conn->connect_error);
    }

    // 使用预处理语句防止SQL注入
    $stmt = $conn->prepare("INSERT INTO products (name, price, description, image) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        die("预处理失败：" . $conn->error);
    }
    $stmt->bind_param("sdss", $name, $price, $description, $uploadPath);

    if ($stmt->execute()) {
        echo "商品上传成功！<br>";
        echo "<a href='upload_product.html'>继续上传商品</a>";
    } else {
        echo "数据库插入失败：" . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "非法请求";
}
?>
