<?php
session_start();

if (!isset($_SESSION["KH_USERNAME"])) {
    header("Location: /travel/login.php");
    exit(); // Đảm bảo kết thúc việc thực thi mã PHP sau khi chuyển hướng
}

include("inc/header.php");

// Thực hiện kết nối đến cơ sở dữ liệu
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "giraffe";

$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$loggedInUser = $_SESSION["KH_USERNAME"];

// Truy vấn để lấy lịch sử đặt tour của người dùng đã đăng nhập
$sql = "SELECT hoadon.HD_MA, hoadon.HD_NGAYLAP, tour.T_TEN, hoadon.HD_SONGUOI, hoadon.HD_TONGTIEN, khachhang.KH_HOTEN
        FROM hoadon
        INNER JOIN tour ON hoadon.T_MA = tour.T_MA
        INNER JOIN khachhang ON hoadon.KH_MA = khachhang.KH_MA
        WHERE khachhang.KH_USERNAME = '$loggedInUser'
        ORDER BY hoadon.HD_NGAYLAP DESC"; // Sắp xếp theo ngày đặt giảm dần


$result = $conn->query($sql);

?>
<div class="hero overlay py-0 bg-white">
    <div class="img-bg rellax">
        <img src="images/nen.jpg" alt="Image" class="img-fluid">
    </div>

    <div class="container">
        <div class="row align-items-center justify-content-start">
            <div class="col-lg-6 mx-auto text-center">
                <h1 class="heading" data-aos="fade-up">LỊCH SỬ GIAO DỊCH</h1>
            </div>
        </div>
    </div>
</div>
<div class="container">
    <table class="table">
        <thead>
            <tr>
                <th>STT</th>
                <th>Ngày đặt</th>
                <th>Tên tour</th>
                <th>Tên Khach hang</th>
                <th>Số lượng người</th>
                <th>Tổng tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                $count = 0;
                while ($row = $result->fetch_assoc()) {
                    $count++;
                    echo "<tr>";
                    echo "<td>" . $count . "</td>";
                    echo "<td>" . $row["HD_NGAYLAP"] . "</td>";
                    echo "<td>" . $row["T_TEN"] . "</td>";
                    echo "<td>" . $row["KH_HOTEN"] . "</td>";
                    echo "<td>" . $row["HD_SONGUOI"] . "</td>";
                    echo "<td>" . $row["HD_TONGTIEN"] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>Không có dữ liệu</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php
include('inc/footer.php');
?>