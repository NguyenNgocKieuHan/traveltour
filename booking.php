<?php
session_start();

if (!isset($_SESSION["KH_USERNAME"])) {
    header("Location: /travel/login.php");
    exit();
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

$sqlKhachHang = "SELECT KH_MA, KH_HOTEN, KH_SDT,KH_DIACHI FROM khachhang WHERE KH_USERNAME = ?";
$stmtKhachHang = $conn->prepare($sqlKhachHang);
$stmtKhachHang->bind_param("s", $loggedInUser);
$stmtKhachHang->execute();
$resultKhachHang = $stmtKhachHang->get_result();

if ($resultKhachHang->num_rows > 0) {
    $rowKhachHang = $resultKhachHang->fetch_assoc();
    $KH_MA = $rowKhachHang['KH_MA'];
    $KH_HOTEN = $rowKhachHang['KH_HOTEN'];
    $KH_SDT = $rowKhachHang['KH_SDT'];
    $KH_DIACHI = $rowKhachHang['KH_DIACHI'];
    // $KH_EMAIL = $rowKhachHang['KH_EMAIL'];
}

if (isset($_GET['T_MA'])) {
    $selectedTourId = $_GET['T_MA'];

    // Fetch tour name
    $sqlTourName = "SELECT T_TEN FROM tour WHERE T_MA = ?";
    $stmtTourName = $conn->prepare($sqlTourName);
    $stmtTourName->bind_param("i", $selectedTourId);
    $stmtTourName->execute();
    $resultTourName = $stmtTourName->get_result();

    if ($resultTourName->num_rows > 0) {
        $tourName = $resultTourName->fetch_assoc()['T_TEN'];
    } else {
        die("Không tìm thấy tour tương ứng.");
    }

    // Fetch departure dates
    $sqlDepartureDates = "SELECT T_NGAYKHOIHANH FROM tour WHERE T_MA = ?";
    $stmtDepartureDates = $conn->prepare($sqlDepartureDates);
    $stmtDepartureDates->bind_param("i", $selectedTourId);
    $stmtDepartureDates->execute();
    $resultDepartureDates = $stmtDepartureDates->get_result();

    $departureDates = [];
    if ($resultDepartureDates->num_rows > 0) {
        while ($rowDepartureDate = $resultDepartureDates->fetch_assoc()) {
            $departureDates[] = $rowDepartureDate['T_NGAYKHOIHANH'];
        }
    }

    // Fetch tour types
    $sqlTourTypes = "SELECT loaitour.LT_TEN
                     FROM tour
                     LEFT JOIN loaitour ON tour.LT_MA = loaitour.LT_MA
                     WHERE tour.T_MA = ?";
    $stmtTourTypes = $conn->prepare($sqlTourTypes);
    $stmtTourTypes->bind_param("i", $selectedTourId);
    $stmtTourTypes->execute();
    $resultTourTypes = $stmtTourTypes->get_result();

    $tourTypes = [];
    if ($resultTourTypes->num_rows > 0) {
        while ($rowTourType = $resultTourTypes->fetch_assoc()) {
            $tourTypes[] = $rowTourType['LT_TEN'];
        }
    }
}
// Thực hiện truy vấn cơ sở dữ liệu để lấy thông tin giá của tour
$sqlPrice = "SELECT GT_GIA FROM tour WHERE T_MA = ?";
$stmtPrice = $conn->prepare($sqlPrice);
$stmtPrice->bind_param("i", $selectedTourId);
$stmtPrice->execute();
$resultPrice = $stmtPrice->get_result();

if ($resultPrice->num_rows > 0) {
    $tourPrice = $resultPrice->fetch_assoc()['GT_GIA'];
} else {
    $tourPrice = 0; // Nếu không tìm thấy giá, đặt giá bằng 0 hoặc giá trị mặc định khác
}

?>


<script src="https://kit.fontawesome.com/a076d05399.js"></script>
<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />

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

<form id="dangkytour" action="hoadon.php" method="post" onsubmit="return validateForm()">
    <div class="golden-form wrapper">
        <div class="form-enclose">
            <div class="form-section">
                <!-- <input type="hidden" name="T_MA" value="<?= $selectedTourId ?>"> -->
                <input type="hidden" name="ngaykhoihanh" value="<?= $selectedTourDate ?>">
                <input type="hidden" name="LT_MA" value="<?= $selectedTourType ?>">
                <input type="hidden" name="soluongdangky" value="<?= $numberOfParticipants ?>">
                <input type="hidden" name="giaTour" value="<?= $tourPrice ?>">

                <div class="row">
                    <div class="col-lg-6">
                        <label for="KH_HOTEN" class="form-label">Họ và tên:<span class="error">* </span></label>
                        <input type="text" class="form-control" id="KH_HOTEN" value="<?= $KH_HOTEN; ?>" name="KH_HOTEN" readonly>
                    </div>
                    <div class="col-lg-6">
                        <label for="KH_SDT" class="form-label">Số điện thoại:<span class="error">* </span></label>
                        <input type="text" class="form-control" id="KH_SDT" value="<?= $KH_SDT; ?>" name="KH_SDT" readonly>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <label for="KH_DIACHI" class="form-label">Địa chỉ:<span class="error">* </span></label>
                        <input type="text" class="form-control" id="KH_DIACHI" value="<?= $KH_DIACHI; ?>" name="KH_DIACHI" readonly>
                    </div>
                    <!-- <div class="col-lg-6">
                        <label for="date" class="form-label">Địa chỉ:<span class="error">* </span></label>
                        <input type="text" class="form-control" id="date" value="<?= $departureDates; ?>" name="date"
                            readonly>
                    </div> -->
                    <div class="col-lg-6">
                        <label for="T_NGAYKHOIHANH" class="form-label">Ngày khởi hành:<span class="error">*
                            </span></label>
                        <select class="form-control" id="ngaykhoihanh" name="ngaykhoihanh" readonly>
                            <?php foreach ($departureDates as $date) : ?>
                                <option value="<?= $date ?>"><?= $date ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- <div class="col-lg-6">
                        <label for="KH_EMAIL" class="form-label">Email:<span class="error">* </span></label>
                        <input type="text" class="form-control" id="KH_EMAIL" value="<?= $KH_EMAIL; ?>" name="KH_EMAIL" readonly>
                    </div> -->
                </div>

                <div class="row">
                    <div class="col-lg-6">
                        <label for="T_MA" class="form-label">Tên tour:<span class="error">* </span></label>
                        <input type="text" class="form-control" id="T_MA" value="<?= $tourName; ?>" name="T_MA" readonly>
                    </div>
                    <div class="col-lg-6">
                        <label for="LT_MA" class="form-label">Loại tour:<span class="error">* </span></label>
                        <select class="form-control" id="LT_MA" name="LT_MA" readonly>
                            <?php foreach ($tourTypes as $type) : ?>
                                <option value="<?= $type ?>"><?= $type ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row">

                    <div class="col-lg-6">
                        <label for="soluongdangky" class="form-label"><span><i class="icon-edit"></i></span>Số lượng
                            đăng
                            ký:</label>
                        <input type="number" name="soluongdangky" class="form-control" min="1" max="30" placeholder="Xin vui lòng nhập số lượng đăng ký tại đây!!" required />
                    </div>
                    <div class="col-lg-6">
                        <label for="tourPrice" class="form-label">Giá tour:<span class="error">* </span></label>
                        <input type="text" class="form-control" id="tourPrice" value="<?= $tourPrice; ?>" name="tourPrice" readonly>
                    </div>
                </div>
                <div class="col-lg-6">
                    <!-- <button onclick="window.location.href='hoadon.php?T_MA=<?php echo isset($tour['T_MA']) ? $tour['T_MA'] : ''; ?>'" class="btn1 btn-primary py-3 px-5">Đặt tour</button> -->

                    <button type="submit" class="btn1 btn-primary py-3 px-5" name="button_tinh">Đặt tour</button>
                </div>
            </div>
        </div>
    </div>
</form>
<script>
    function validateForm() {
        // Validate other fields here if needed
        return confirm("Bạn có chắc chắn muốn đặt tour này?");
    }
</script>

<?php include('inc/footer.php'); ?>