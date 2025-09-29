 <?php
    include "inc/header.php" ?>
 <main>
     <div class="hero overlay py-0 bg-white">
         <div class="img-bg rellax">
             <img src="images/nen.jpg" alt="Image" class="img-fluid">
         </div>
         <div class="container">
             <div class="row align-items-center justify-content-start">
                 <div class="col-lg-6 mx-auto text-center">

                     <h1 class="heading" data-aos="fade-up">CHI TIẾT TOUR
                         <?php echo isset($tour['T_TEN']) ? $tour['T_TEN'] : ''; ?></h1>
                     <p class="mb-5" data-aos="fade-up">Thông tin tour sẽ được miêu tả rõ ràng cụ thể tại đây.</p>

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
     <div class="row">
         <!-- Phần header của trang -->
         <?php include('inc/header.php'); ?>

         <!-- Kết nối và truy vấn cơ sở dữ liệu để lấy thông tin tour -->
         <?php
            $conn = mysqli_connect("localhost", "root", "", "giraffe");

            if (!$conn) {
                die("Kết nối tới cơ sở dữ liệu thất bại: " . mysqli_connect_error());
            }

            // Kiểm tra xem người dùng đã đăng nhập hay chưa
            // if (!isset($_SESSION['KH_USERNAME'])) {
            //     echo "Vui lòng đăng nhập để thực hiện đánh giá.";
            //     exit();
            // }

            // Lấy mã tour từ URL
            $T_MA = isset($_GET['T_MA']) ? $_GET['T_MA'] : 0;

            // Truy vấn cơ sở dữ liệu để lấy thông tin tour
            $query = "SELECT tour.*, loaitour.LT_TEN
              FROM tour
              LEFT JOIN loaitour ON tour.LT_MA = loaitour.LT_MA
              WHERE tour.T_MA = $T_MA";

            $result = mysqli_query($conn, $query);

            if ($result && mysqli_num_rows($result) > 0) {
                $tour = mysqli_fetch_assoc($result);
            } else {
                echo "Không tìm thấy thông tin tour.";
            }
            ?>

         <!-- Hiển thị thông tin chi tiết tour trong bảng -->
         <h2>Chi tiết Tour <?php echo isset($tour['T_TEN']) ? $tour['T_TEN'] : ''; ?></h2>
         <table>
             <tr>
                 <th>Thông tin</th>
                 <td><?php echo isset($tour['T_TEN']) ? $tour['T_TEN'] : ''; ?></td>
             </tr>
             <tr>
                 <th>Loại tour</th>
                 <td><?php echo isset($tour['LT_TEN']) ? $tour['LT_TEN'] : ''; ?></td>
             </tr>
             <tr>
                 <th>Giá</th>
                 <td><?php echo isset($tour['GT_GIA']) ? number_format($tour['GT_GIA'], 0, ",", ".") . ' VNĐ' : ''; ?>
                 </td>
             </tr>
             <tr>
                 <th>Ngày khởi hành</th>
                 <td><?php echo isset($tour['T_NGAYKHOIHANH']) ? $tour['T_NGAYKHOIHANH'] : ''; ?></td>
             </tr>
             <tr>
                 <th>Hình ảnh</th>
                 <td><img src="images/<?php echo isset($tour['T_HINHANH']) ? $tour['T_HINHANH'] : ''; ?>" alt="Hình ảnh tour" class="img-tour" style="max-width: 300px; max-height: 200px;"></td>

             </tr>
             <tr>
                 <th>Mô tả</th>
                 <td><?php echo isset($tour['T_MOTA']) ? $tour['T_MOTA'] : ''; ?></td>
             </tr>

         </table>
         <button onclick="window.location.href='booking.php?T_MA=<?php echo isset($tour['T_MA']) ? $tour['T_MA'] : ''; ?>'" class="btn2">Đặt tour</button>

     </div>
     <div class="text-start">
         <!-- Form để đánh giá tour -->
         <form action="submit_review.php?T_MA=<?php echo $T_MA; ?>" method="POST">
             <input type="hidden" name="T_MA" value="<?php echo isset($tour['T_MA']) ? $tour['T_MA'] : ''; ?>">
             <input type="hidden" name="KH_MA" value="<?php echo isset($KH_MA) ? $KH_MA : ''; ?>">
             <label for="R_RATING">Rating:</label>
             <select name="R_RATING" id="R_RATING">
                 <option value="5">5 Sao</option>
                 <option value="4">4 Sao</option>
                 <option value="3">3 Sao</option>
                 <option value="2">2 Sao</option>
                 <option value="1">1 Sao</option>
             </select>
             <br>
             <label for="R_COMMENT">Nhận xét:</label><br>
             <textarea id="R_COMMENT" name="R_COMMENT" rows="4" cols="50"></textarea><br>
             <input type="submit" value="Gửi đánh giá">
         </form>
     </div>
     </div>
     <!-- Đóng kết nối đến cơ sở dữ liệu -->
     <?php mysqli_close($conn); ?>
 </main>
 <?php include("inc/footer.php"); ?>