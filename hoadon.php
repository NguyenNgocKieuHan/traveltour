<?php
// Start session
session_start();

// Include file kết nối đến cơ sở dữ liệu
include('inc/header.php');
require_once("connect.php");

// Lấy thông tin từ form đặt tour
$selectedTourId = $_POST['T_MA'];
$selectedTourDate = $_POST['ngaykhoihanh'];
$selectedTourType = $_POST['LT_MA'];
$numberOfParticipants = $_POST['soluongdangky'];
$tourPrice = $_POST['giaTour'];


$sqlTourInfo = "SELECT T_TEN FROM tour WHERE T_MA = ?";
$stmtTourInfo = $conn->prepare($sqlTourInfo);
$stmtTourInfo->bind_param("i", $selectedTourId);
$stmtTourInfo->execute();
$resultTourInfo = $stmtTourInfo->get_result();

if ($resultTourInfo->num_rows > 0) {
    $rowTourInfo = $resultTourInfo->fetch_assoc();
    $tourName = $rowTourInfo['T_TEN'];
} else {
    $tourName = "Không tìm thấy thông tin tour";
}
// $tourName = $_POST['T_TEN']; // Thêm lấy tên tour từ form

// Kiểm tra session KH_USERNAME đã được thiết lập hay chưa
if (!isset($_SESSION['KH_USERNAME'])) {
    echo "Session KH_USERNAME chưa được thiết lập.";
    exit();
}

$loggedInUser = $_SESSION["KH_USERNAME"];

$sqlKhachHang = "SELECT KH_MA, KH_HOTEN, KH_SDT FROM khachhang WHERE KH_USERNAME = ?";
$stmtKhachHang = $conn->prepare($sqlKhachHang);
$stmtKhachHang->bind_param("s", $loggedInUser);
$stmtKhachHang->execute();
$resultKhachHang = $stmtKhachHang->get_result();

if ($resultKhachHang->num_rows > 0) {
    $rowKhachHang = $resultKhachHang->fetch_assoc();
    // $KH_MA = $rowKhachHang['KH_MA'];
    $KH_HOTEN = $rowKhachHang['KH_HOTEN'];
    $KH_SDT = $rowKhachHang['KH_SDT'];
    // $KH_DIACHI = $rowKhachHang['$KH_DIACHI'];
}

?>

<body>
    <div class="hero overlay py-0 bg-white">
        <div class="img-bg rellax">
            <img src="images/nen.jpg" alt="Image" class="img-fluid">
        </div>

        <div class="container">
            <div class="row align-items-center justify-content-start">
                <div class="col-lg-6 mx-auto text-center">
                    <h1 class="heading" data-aos="fade-up">ĐẶT TOUR</h1>
                </div>
            </div>
        </div>
    </div>
    <table>

        <tr>
            <th>Tên khách hàng</th>
            <td><?= $KH_HOTEN ?></td>
        </tr>
        <tr>
            <th>Số điện thoại</th>
            <td><?= $KH_SDT ?></td>
        </tr>
        <tr>
            <th>Tên tour</th>
            <td><?= $tourName ?></td>
        </tr>
        <tr>
            <th>Ngày khởi hành</th>
            <td><?= $selectedTourDate ?></td>
        </tr>
        <tr>
            <th>Loại tour</th>
            <td><?= $selectedTourType ?></td>
        </tr>
        <tr>
            <th>Số lượng người đăng ký</th>
            <td><?= $numberOfParticipants ?></td>
        </tr>
        <tr>
            <th>Giá tour (VNĐ)</th>
            <td><?= $tourPrice ?></td>
        </tr>
        <tr>
            <th>Tổng tiền (VNĐ)</th>
            <td><?= $tourPrice * $numberOfParticipants ?></td>
        </tr>
        <tr>
            <th>Ngày đặt tour</th>
            <td><?= date("Y-m-d") ?></td>
        </tr>
    </table>
    <button onclick="datTour()">Đặt tour</button>
</body>
<script>
    function datTour() {
        alert("Đặt tour thành công!");
        // Thêm mã JavaScript để xử lý khi nhấn nút button
    }
</script>
<!-- <h1>Hóa đơn đặt tour</h1>
    <p>Tên khách hàng: <?= $KH_HOTEN ?></p>
    <p>Số điện thoại: <?= $KH_SDT ?></p>
    <p>Địa chỉ: <?= $KH_DIACHI ?></p>
    <p>Tên tour: <?= $tourName ?></p> Hiển thị tên tour
    <p>Tên tour: <?= $selectedTourId ?></p> 
    <p>Ngày khởi hành: <?= $selectedTourDate ?></p>
    <p>Loại tour: <?= $selectedTourType ?></p>
    <p>Số lượng người đăng ký: <?= $numberOfParticipants ?></p>
    <p>Giá tour cho 1 người là: <?= $tourPrice ?> VND</p>
    <p>Tổng tiền cho <?= $numberOfParticipants ?> người là: <?= $tourPrice * $numberOfParticipants ?> VND</p>
    <p>Ngày đặt tour: <?= date("Y-m-d") ?></p> -->
</body>

</html>

<?php
// Đóng kết nối đến cơ sở dữ liệu
include('inc/footer.php');
?>