<?php
session_start();

if (!isset($_SESSION["KH_USERNAME"])) {
    header("Location: /travel/login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "giraffe";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Lấy T_MA từ URL
$T_MA = isset($_GET['T_MA']) ? $_GET['T_MA'] : 0;

// Kiểm tra sự tồn tại của T_MA trong bảng tour
$sqlCheckTour = "SELECT COUNT(*) AS count FROM tour WHERE T_MA = ?";
$stmtCheckTour = $conn->prepare($sqlCheckTour);
$stmtCheckTour->bind_param("i", $T_MA);
$stmtCheckTour->execute();
$resultCheckTour = $stmtCheckTour->get_result();
$rowCheckTour = $resultCheckTour->fetch_assoc();
if ($rowCheckTour['count'] == 0) {
    // Giá trị của T_MA không tồn tại trong bảng tour, xử lý trường hợp này
    echo "Không tìm thấy tour tương ứng.";
    exit;
}

// Tiếp tục xử lý thêm hóa đơn vào bảng hoadon
// Thêm dữ liệu vào bảng hoadon
$sqlInsertHoaDon = "INSERT INTO hoadon (T_MA, KH_MA, HD_SONGUOI, HD_NGAYLAP, HD_TONGTIEN) VALUES (?, ?, ?, ?, ?)";
$stmtInsertHoaDon = $conn->prepare($sqlInsertHoaDon);
$stmtInsertHoaDon->bind_param("iisis", $T_MA, $KH_MA, $soluongdangky, $HD_NGAYLAP, $tongtien);

if ($stmtInsertHoaDon->execute()) {
    $newId = $stmt_insert->insert_id;
    // Chuyển hướng sang trang hóa đơn với mã hóa đơn mới tạo
    header("Location: hoadon.php?HD_MA=$newId");
    exit;
} else {
    // Xử lý trường hợp thất bại khi thêm hóa đơn
    echo "Lỗi: " . $sqlInsertHoaDon . "<br>" . $conn->error;
}

$conn->close();
