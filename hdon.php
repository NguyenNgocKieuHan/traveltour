<?php
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION["KH_USERNAME"])) {
    header("Location: /travel/login.php");
    exit(); // Dừng việc thực thi tiếp theo và chuyển hướng người dùng đến trang đăng nhập
}

include("inc/header.php");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "giraffe";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$loggedInUser = $_SESSION["KH_USERNAME"];

// Lấy thông tin hóa đơn của khách hàng từ cơ sở dữ liệu
$sqlHoaDon = "SELECT * FROM hoadon WHERE KH_MA = ?";
$stmtHoaDon = $conn->prepare($sqlHoaDon);
$stmtHoaDon->bind_param("s", $loggedInUser);
$stmtHoaDon->execute();
$resultHoaDon = $stmtHoaDon->get_result();

?>

<div class="container">
    <h2>Danh sách hóa đơn</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Mã hóa đơn</th>
                <th>Mã tour</th>
                <th>Số lượng người</th>
                <th>Ngày lập</th>
                <th>Tổng tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $resultHoaDon->fetch_assoc()) : ?>
            <tr>
                <td><?php echo $row['HD_MA']; ?></td>
                <td><?php echo $row['T_MA']; ?></td>
                <td><?php echo $row['HD_SONGUOI']; ?></td>
                <td><?php echo $row['HD_NGAYLAP']; ?></td>
                <td><?php echo $row['HD_TONGTIEN']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include('inc/footer.php'); ?>