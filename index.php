<?php
// --- PHẦN 1: CẤU HÌNH KẾT NỐI DATABASE ---
$servername = "localhost";
$username = "root";      // Mặc định của XAMPP
$password = "";          // Mặc định của XAMPP để trống
$dbname = "gocsach_db";  // Tên database mới

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Thiết lập font chữ tiếng Việt cho kết nối
$conn->set_charset("utf8");

// Truy vấn lấy danh sách sách (Mới nhất lên đầu)
$sql = "SELECT * FROM books ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Góc Sách - Review & Chia Sẻ</title>
    <!-- Thư viện Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Thư viện Icon FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Font chữ Google -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap');
        body { font-family: 'Roboto', sans-serif; }
        .banner-gradient { background: linear-gradient(90deg, #00c6ff 0%, #0072ff 100%); }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-white text-gray-800">

    <!-- Top Bar -->
    <div class="bg-black text-white text-xs py-2">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <div class="flex space-x-4">
                <!-- Hiển thị ngày hiện tại bằng PHP -->
                <span><?php echo "Hôm nay: " . date("d/m/Y"); ?></span>
                <span class="font-bold cursor-pointer hover:text-blue-400">Top Sách Bán Chạy</span>
            </div>
            <div class="flex space-x-4">
                <a href="#" class="hover:text-blue-400"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="hover:text-blue-400"><i class="fab fa-instagram"></i></a>
                <a href="#" class="hover:text-blue-400"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </div>

    <!-- Header & Navbar -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex flex-col md:flex-row justify-between items-center">
            
            <!-- Logo Góc Sách -->
            <div class="flex flex-col items-center mb-4 md:mb-0">
                <a href="index.php" class="text-red-700 text-3xl font-bold flex flex-col items-center hover:opacity-80 transition">
                    <i class="fas fa-book-reader mb-1"></i>
                    <span class="text-xl tracking-widest uppercase">Góc Sách</span>
                </a>
                <span class="text-xs text-gray-500 tracking-wide">Review & Share</span>
            </div>

            <!-- Banner Quảng Cáo -->
            <div class="hidden md:flex w-2/3 h-24 banner-gradient rounded-lg relative overflow-hidden text-white items-center justify-between px-8 mx-4 shadow-md">
                <div class="z-10">
                    <h2 class="text-2xl font-bold">THẾ GIỚI SÁCH</h2>
                    <p class="text-sm opacity-90">Khám phá tri thức vô tận</p>
                </div>
                <div class="z-10">
                    <button class="bg-white text-blue-600 px-5 py-2 rounded-full font-bold text-sm hover:bg-gray-100 transition shadow-sm">
                        Xem Ngay <i class="fas fa-arrow-right ml-1"></i>
                    </button>
                </div>
                <!-- Họa tiết trang trí -->
                <div class="absolute top-[-20px] left-[-20px] w-24 h-24 bg-white opacity-10 rounded-full"></div>
                <div class="absolute bottom-[-40px] right-[50px] w-32 h-32 bg-white opacity-10 rounded-full"></div>
            </div>

             <!-- Mobile Icons -->
             <div class="md:hidden flex items-center space-x-4">
                <i class="fas fa-search text-lg"></i>
                <i class="fas fa-shopping-bag text-lg text-blue-500"></i>
            </div>
        </div>

        <!-- Menu Điều Hướng -->
        <nav class="border-t border-gray-100 bg-white">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center py-3 overflow-x-auto whitespace-nowrap scrollbar-hide">
                    <ul class="flex space-x-6 text-sm font-medium uppercase text-gray-700">
                        <li class="text-blue-600 border-b-2 border-blue-600 pb-1"><a href="index.php">Trang Chủ</a></li>
                        <li class="hover:text-blue-600 cursor-pointer transition">Review Sách</li>
                        <li class="hover:text-blue-600 cursor-pointer transition">Tác Giả</li>
                        <li class="hover:text-blue-600 cursor-pointer transition">Top List</li>
                        <li class="hover:text-blue-600 cursor-pointer transition">Kỹ Năng Đọc</li>
                        <li class="hover:text-blue-600 cursor-pointer transition">Cộng Đồng</li>
                    </ul>
                    <div class="hidden md:block">
                        <div class="relative">
                            <input type="text" placeholder="Tìm kiếm sách..." class="pl-3 pr-8 py-1 border rounded-full text-sm focus:outline-none focus:border-blue-500">
                            <i class="fas fa-search text-gray-400 absolute right-3 top-2 text-xs"></i>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Nội dung chính -->
    <main class="container mx-auto px-4 py-8 min-h-screen">
        
        <!-- Tiêu đề section -->
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold border-l-4 border-blue-500 pl-3">Mới Cập Nhật</h2>
            <a href="#" class="text-sm text-blue-500 hover:underline">Xem tất cả</a>
        </div>

        <!-- Grid Sách (Hiển thị từ Database) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <?php
            // --- PHẦN 2: HIỂN THỊ DỮ LIỆU ---
            if ($result && $result->num_rows > 0) {
                // Lặp qua từng dòng dữ liệu
                while($row = $result->fetch_assoc()) {
                    // Xử lý ngày tháng
                    $date = date("d/m/Y", strtotime($row["publish_date"]));
                    ?>
                    
                    <!-- Thẻ Sách (Card) -->
                    <div class="flex flex-col group cursor-pointer h-full">
                        <div class="overflow-hidden rounded-lg mb-3 relative shadow-sm border border-gray-100">
                            <!-- Ảnh bìa sách -->
                            <img src="<?php echo $row['image_url']; ?>" 
                                 alt="<?php echo htmlspecialchars($row['title']); ?>" 
                                 class="w-full h-64 object-cover transform transition duration-500 group-hover:scale-105"
                                 onerror="this.src='https://via.placeholder.com/300x400?text=No+Image'"> <!-- Fallback nếu ảnh lỗi -->
                            
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition duration-300"></div>
                            
                            <!-- Badge Category -->
                            <span class="absolute top-2 left-2 bg-blue-600 text-white text-[10px] px-2 py-1 rounded shadow uppercase font-bold">
                                <?php echo $row['category']; ?>
                            </span>
                        </div>

                        <!-- Thông tin sách -->
                        <div class="flex flex-col flex-grow">
                            <div class="flex items-center text-xs text-gray-500 mb-2 space-x-2">
                                <span class="font-medium text-gray-700"><i class="far fa-user mr-1"></i><?php echo $row['author']; ?></span>
                                <span class="text-gray-300">|</span>
                                <span><i class="far fa-clock mr-1"></i><?php echo $date; ?></span>
                            </div>
                            
                            <h3 class="text-lg font-bold leading-tight group-hover:text-blue-600 transition duration-300 line-clamp-2 mb-2">
                                <a href="#"><?php echo $row['title']; ?></a>
                            </h3>
                            
                            <p class="text-sm text-gray-500 line-clamp-2 mb-4">
                                <?php echo $row['description'] ?? 'Chưa có mô tả cho cuốn sách này.'; ?>
                            </p>
                        </div>
                    </div>

                    <?php
                }
            } else {
                echo '<div class="col-span-4 text-center py-10 text-gray-500">Chưa có cuốn sách nào trong cơ sở dữ liệu.</div>';
            }
            // Đóng kết nối
            $conn->close();
            ?>

        </div>
    </main>

    <!-- Nút nổi (Floating Action Buttons) -->
    <div class="fixed bottom-8 right-8 z-50 flex flex-col space-y-4">
        <button class="bg-cyan-500 hover:bg-cyan-600 text-white p-3 rounded-full shadow-lg transition transform hover:scale-110" title="Đăng bài mới">
            <i class="fas fa-pen-nib text-lg"></i>
        </button>
        <button class="bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-full shadow-lg transition transform hover:scale-110 relative">
            <i class="fas fa-shopping-bag text-xl"></i>
            <div class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full">0</div>
        </button>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-100 mt-12 py-8 border-t border-gray-200">
        <div class="container mx-auto px-4 text-center">
            <h3 class="text-xl font-bold text-gray-700 mb-2">Góc Sách</h3>
            <p class="text-gray-500 text-sm mb-4">Kết nối tri thức - Chia sẻ đam mê</p>
            <div class="flex justify-center space-x-4 mb-4">
                <a href="#" class="text-gray-400 hover:text-blue-600"><i class="fab fa-facebook fa-lg"></i></a>
                <a href="#" class="text-gray-400 hover:text-pink-600"><i class="fab fa-instagram fa-lg"></i></a>
                <a href="#" class="text-gray-400 hover:text-blue-400"><i class="fab fa-twitter fa-lg"></i></a>
            </div>
            <p class="text-xs text-gray-400">&copy; 2025 HoaiTruong96. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>