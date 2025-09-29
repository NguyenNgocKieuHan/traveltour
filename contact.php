<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["KH_USERNAME"]) || empty($_SESSION["KH_USERNAME"])) {
    header("Location: login.php");
    exit();
}
$activate = "contact";
include('inc/header.php');

// Kiểm tra xem khách hàng đã đăng nhập hay chưa

// Kết nối đến cơ sở dữ liệu
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "giraffe";

$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Lấy thông tin khách hàng từ cơ sở dữ liệu
// Lấy thông tin khách hàng từ cơ sở dữ liệu
$KH_USERNAME = $_SESSION["KH_USERNAME"];
$sql = "SELECT * FROM khachhang WHERE KH_USERNAME = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $KH_USERNAME);
$stmt->execute();
$result = $stmt->get_result();



if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $KH_HOTEN = $row['KH_HOTEN'];
} else {
    echo "Không tìm thấy thông tin khách hàng.";
    exit();
}

// Xử lý khi form được submit
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // Kiểm tra dữ liệu đầu vào
    if (empty($_POST["LH_NOIDUNG"]) || empty($_POST["KH_HOTEN"])) {
        echo "Vui lòng điền đầy đủ thông tin.";
        exit();
    }
    $KH_HOTEN =  $_POST["KH_HOTEN"];
    $LH_NOIDUNG = $_POST["LH_NOIDUNG"];

    // Chỉ định câu lệnh SQL với hai cột
    $insert_sql = "INSERT INTO lienhe (KH_HOTEN, LH_NOIDUNG) VALUES (?, ?)";

    // Chuẩn bị câu lệnh SQL
    $stmt = $conn->prepare($insert_sql);

    // Gán giá trị cho các tham số và thực thi câu lệnh SQL
    $stmt->bind_param("ss", $KH_HOTEN, $LH_NOIDUNG); // Hai giá trị string
    $stmt->execute();


    if ($stmt->execute()) {
        echo '<script>
            alert("Thông tin đã được gửi thành công.");
            location="index.php";</script>';
        exit();
    } else {
        echo "Lỗi SQL: " . $stmt->errno . " - " . $stmt->error . "<br>";
    }
}

?>

<!-- Các phần còn lại của mã HTML -->
<!-- #region-->

<head>
    <link rel="stylesheet" href="css/style.css">
    <!-- <link rel="stylesheet" href="css/skeleton.css"> -->

</head>

<div class="hero overlay py-0">
    <div class="img-bg rellax ">
        <img src="images/nen.jpg" alt="Image" class="img-fluid">
    </div>
    <div class="container">
        <div class="row align-items-center justify-content-start">
            <div class="col-lg-6 mx-auto text-center">

                <h1 class="heading" data-aos="fade-up">LIÊN HỆ</h1>
                </h1>
                <p class="mb-4" data-aos="fade-up">Tại đây bạn có thể đưa ra những câu hỏi, thắc mắc và chúng tôi sẽ
                    giải đáp giúp bạn.</p>
                <div data-aos="fade-up">
                    <a href="https://youtu.be/NhJrf3F1hCI?t=126"
                        class="play-button align-items-center d-flex glightbox3">
                        <span class="icon-button me-3">
                            <span class="icon-play"></span>
                        </span>
                        <span class="caption">Watch Video</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function() {
    $().UItoTop({
        easingType: 'easeOutQuart'
    });
});
</script>
<div class="row py-5 px-0 m-0">
    <div class="col-6 ">
        <h2>THÔNG TIN LIÊN LẠC</h2>
        <form id="form p-0 m-0" action="" method="POST">
            <div class="col-lg-63">
                <label for="KH_HOTEN" class="form-label">Họ và tên:<span class="error">* </span></label>
                <input type="text" class="form-control" id="KH_HOTEN" value="<?php echo $KH_HOTEN; ?>" name="KH_HOTEN"
                    readonly>
            </div>

            <div class="col-lg-63">
                <label for="LH_NOIDUNG" class="form-label">Message:<span class="error"> </span></label>
                <input type="text" class="form-control" id="LH_NOIDUNG" placeholder="Nhập câu hỏi" name="LH_NOIDUNG"
                    required>
            </div><br><br>
            <div class="col-lg-63">
                <button type="submit" class="btn btn-primary py-3 px-5" name="gui">Gửi</button>
            </div>
        </form>
    </div>
    <div class="col-6 order-lg-1">

        <figure class="">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15716.248961812964!2d105.7678787942648!3d10.011717790183933!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31a0882b9a237601%3A0xf924331be06bfb14!2zUGjGsMahbmcgVHJhbmcgQ-G6p24gVGjGoQ!5e0!3m2!1svi!2s!4v1608912333584!5m2!1svi!2s"
                width="600" height="450" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false"
                tabindex="0"></iframe>
        </figure>

    </div>

    <?php
    @include 'inc/footer.php';
    ?>

    <script>
    $(function() {
        $('#bookingForm').bookingForm({
            ownerEmail: '#'
        });
    })
    </script>