<?php
// Kiểm tra xem dữ liệu đã được gửi từ form hay chưa
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Kết nối đến cơ sở dữ liệu
    $conn = mysqli_connect("localhost", "root", "", "giraffe");

    // Kiểm tra kết nối
    if (!$conn) {
        die("Kết nối tới cơ sở dữ liệu thất bại: " . mysqli_connect_error());
    }

    // Lấy dữ liệu từ form
    $T_MA = $_POST['T_MA'];
    $KH_MA = $_POST['KH_MA'];
    $R_RATING = $_POST['R_RATING'];
    $R_COMMENT = $_POST['R_COMMENT'];

    // Tạo truy vấn SQL để chèn dữ liệu vào bảng review
    $sql = "INSERT INTO review (T_MA, KH_MA, R_RATING, R_COMMENT) VALUES (?, ?, ?, ?)";

    // Chuẩn bị truy vấn
    $stmt = mysqli_prepare($conn, $sql);

    // Kiểm tra xem truy vấn đã được chuẩn bị thành công hay không
    if ($stmt) {
        // Bind các biến vào truy vấn dưới dạng tham số
        mysqli_stmt_bind_param($stmt, "iiis", $T_MA, $KH_MA, $R_RATING, $R_COMMENT);

        // Thực thi truy vấn
        if (mysqli_stmt_execute($stmt)) {
            echo '<script>
            alert("Đăng bình luận thành công! ")
            location="tour.php";</script>';
        } else {
            echo "Lỗi khi thêm đánh giá: " . mysqli_error($conn);
        }

        // Đóng truy vấn
        mysqli_stmt_close($stmt);
    } else {
        echo "Lỗi khi chuẩn bị truy vấn: " . mysqli_error($conn);
    }

    // Đóng kết nối đến cơ sở dữ liệu
    mysqli_close($conn);
}
