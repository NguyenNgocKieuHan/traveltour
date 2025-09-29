<?php
$activate = "tour";
include('inc/header.php');
include('function.php');
include('connect.php');

$host = "localhost";  // Địa chỉ máy chủ MySQL
$username = "root";  // Tên đăng nhập MySQL
$password = "";  // Mật khẩu MySQL
$database = "giraffe";  // Tên cơ sở dữ liệu

// Thực hiện kết nối đến cơ sở dữ liệu
$conn = mysqli_connect($host, $username, $password, $database);

// Kiểm tra kết nối
if (!$conn) {
    die("Kết nối tới cơ sở dữ liệu thất bại: " . mysqli_connect_error());
}

$T_TEN = isset($_GET['T_TEN']) ? $_GET['T_TEN'] : "";
$item_per_page = 9;

// Xác định truy vấn SQL
$query = "SELECT tour.*, loaitour.LT_TEN
          FROM tour
          LEFT JOIN loaitour ON tour.LT_MA = loaitour.LT_MA
          WHERE tour.T_TEN LIKE '%" . $T_TEN . "%'
          ORDER BY tour.T_MA ASC";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Lỗi trong quá trình truy vấn cơ sở dữ liệu: " . mysqli_error($conn));
}

$totalRecords = mysqli_query($conn, "SELECT * FROM `tour` WHERE `T_TEN` LIKE '%" . $T_TEN . "%'");
$totalRecords = $totalRecords->num_rows;
$totalPages = ceil($totalRecords / $item_per_page);
?>
</head>

<body>
    <div class="hero overlay py-0 bg-white">
        <div class="img-bg rellax">
            <img src="images/nen.jpg" alt="Image" class="img-fluid">
        </div>
        <div class="container">
            <div class="row align-items-center justify-content-start">
                <div class="col-lg-12 mx-auto text-center">
                    <h1 class="heading" data-aos="fade-up">TOUR CẦN THƠ</h1>
                    <p class="mb-5" data-aos="fade-up">Cần Thơ có thời tiết ôn hoà, dễ chịu với nhiệt độ trung bình
                        khoảng
                        27-28 độ C. Vì vậy mà bạn có thể đi du lịch Cần Thơ bất kì thời điểm nào trong năm. Cần Thơ có 2
                        mùa
                        là mùa mưa và mùa khô. Mỗi mùa ở nơi đây có một vẻ đẹp riêng.</p>
                    <div data-aos="fade-up">
                        <a href="https://youtu.be/NhJrf3F1hCI?t=126" class="play-button align-items-center d-flex glightbox3">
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
    <div class="banners bg-white">
        <form id="product-search" method="GET">
            <input type="text" name="T_TEN" placeholder="Tìm kiếm Tour" class="search" value="<?php echo $T_TEN; ?>" />
            <button type="submit" value="Tìm kiếm" class="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
        </form>
        <div class="row m-0 p-0">
            <!-- Bảng danh sách tour -->
            <h2>Danh sách Tour</h2>
            <table>
                <tr>
                    <th>Tên Tour</th>
                    <th>Loại tour</th>
                    <th>Giá</th>
                    <th>Ngày khởi hành</th>
                    <th>Chi tiết</th>
                </tr>
                <?php
                // Hiển thị danh sách tour
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '<tr>';
                    echo '<td>' . $row["T_TEN"] . '</td>';
                    // echo '<td>' . $row['T_MOTA'] . '</td>';
                    echo '<td>' . $row['LT_TEN'] . '</td>';
                    echo '<td>' . number_format($row['GT_GIA'], 0, ",", ".") . ' VNĐ</td>';
                    echo '<td>' . $row['T_NGAYKHOIHANH'] . '</td>';
                    echo '<td><a href="chitiettour.php?T_MA=' . $row["T_MA"] . '" class="btn3">Xem chi tiết</a></td>';
                    echo '</tr>';
                }
                mysqli_close($conn); ?>
            </table>
        </div>
    </div>


</body>

</html>