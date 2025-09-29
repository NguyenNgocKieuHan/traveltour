<?php
// include("inc/header.php");

// Thông tin kết nối đến cơ sở dữ liệu
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "giraffe";

try {
    // Kết nối đến cơ sở dữ liệu
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    // Thiết lập chế độ lỗi để báo lỗi trong quá trình thao tác với cơ sở dữ liệu
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Thực hiện truy vấn SQL để lấy dữ liệu tour và loại tour từ cơ sở dữ liệu
    $stmtTours = $conn->prepare("SELECT T_MA, T_TEN FROM tour");
    $stmtTours->execute();
    $tours = $stmtTours->fetchAll(PDO::FETCH_ASSOC);

    $stmtLoaiTours = $conn->prepare("SELECT LT_MA, LT_TEN FROM loaitour");
    $stmtLoaiTours->execute();
    $loaiTours = $stmtLoaiTours->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Lỗi kết nối đến cơ sở dữ liệu: " . $e->getMessage();
}

// Kiểm tra xem session chứa thông tin tên khách hàng và số điện thoại không
if (isset($_SESSION['KH_HOTEN']) && isset($_SESSION['KH_SDT'])) {
    // Lấy thông tin từ session
    $KH_HOTEN = $_SESSION['KH_HOTEN'];
    $KH_SDT = $_SESSION['KH_SDT'];
} else {
    // Nếu không có thông tin trong session, gán giá trị mặc định
    $KH_HOTEN = '';
    $KH_SDT = '';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt Tour Du Lịch</title>
    <!-- Link CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<style>
    body {
        font-family: 'Times New Roman', Times, serif;
        background-color: #f2f2f2;
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 600px;
        margin: 50px auto;
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        font-weight: bold;
    }

    input[type="text"],
    input[type="number"],
    input[type="tel"],
    select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-sizing: border-box;
    }

    button[type="submit"] {
        background-color: #007bff;
        color: #fff;
        border: none;
        border-radius: 5px;
        padding: 10px 20px;
        cursor: pointer;
        font-size: 16px;
    }

    button[type="submit"]:hover {
        background-color: #0056b3;
    }
</style>

<body>
    <!-- <div class="hero overlay py-0 bg-white">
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
    </div> -->
    <div class="container">
        <h2>Đặt Tour Du Lịch</h2>
        <form id="bookingForm" action="submit_booking.php" method="post">
            <div class="col-md-6">
                <label for="KH_HOTEN">Tên Khách Hàng:</label>
                <!-- Điền thông tin tên khách hàng từ session vào trường input -->
                <input type="text" id="KH_HOTEN" name="KH_HOTEN" value="<?php echo $KH_HOTEN; ?>" required>
            </div>
            <div class="form-group">
                <label for="T_TEN">Chọn Tour:</label>
                <select id="T_TEN" name="T_TEN" required>
                    <option value="">Chọn Tour</option>
                    <!-- Các option tour sẽ được thêm vào đây bằng PHP -->
                </select>
            </div>
            <div class="form-group">
                <label for="ngaykhoihanh">Chọn Ngày Khởi Hành:</label>
                <input type="date" id="ngaykhoihanh" name="ngaykhoihanh" required>
            </div>
            <div class="form-group">
                <label for="LT_MA">Loại Tour:</label>
                <select id="LT_MA" name="LT_MA" required>
                    <option value="">Chọn Loại Tour</option>
                    <!-- Các option loại tour sẽ được thêm vào đây bằng PHP -->
                </select>
            </div>
            <div class="form-group">
                <label for="ngaykhoihanh">Chọn Ngày Khởi Hành:</label>
                <select id="ngaykhoihanh" name="ngaykhoihanh" required>
                    <option value="">Chọn Ngày Khởi Hành</option>
                    <?php
                    // Lặp qua mảng $tours để hiển thị tùy chọn cho ngày khởi hành
                    foreach ($tours as $tour) {
                        // Hiển thị mỗi ngày khởi hành là một tùy chọn trong danh sách
                        echo '<option value="' . $tour['T_NGAYKHOIHANH'] . '">' . $tour['T_NGAYKHOIHANH'] . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="soluongdangky">Số Lượng Đăng Ký:</label>
                <input type="number" id="soluongdangky" name="soluongdangky" min="1" max="30" required>
            </div>

            <div class="form-group">
                <label for="KH_SDT">Số Điện Thoại:</label>
                <!-- Điền thông tin số điện thoại từ session vào trường input -->
                <input type="tel" id="KH_SDT" name="KH_SDT" value="<?php echo $KH_SDT; ?>" pattern="[-+]?[0-9]*?[0-9]+" required>
            </div>
            <button type="submit">Đặt Tour</button>
        </form>
    </div>
</body>

<?php
// include('inc/footer.php');
?>