<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Góc Sách - Review Sách</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap');
        body {
            font-family: 'Roboto', sans-serif;
        }
        .banner-gradient {
            background: linear-gradient(90deg, #00c6ff 0%, #0072ff 100%);
        }
        /* Custom scrollbar for webkit */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
</head>
<body class="bg-white text-gray-800">

    <!-- Top Bar -->
    <div class="bg-black text-white text-xs py-2">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <div class="flex space-x-4">
                <span id="current-date">Thứ Tư, Tháng mười một 26, 2025</span>
                <span class="font-bold cursor-pointer hover:text-blue-400">Top Sách Bán Chạy</span>
            </div>
            <div class="flex space-x-4">
                <a href="#" class="hover:text-blue-400"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="hover:text-blue-400"><i class="fab fa-instagram"></i></a>
                <a href="#" class="hover:text-blue-400"><i class="fas fa-times"></i></a> <!-- X icon -->
                <a href="#" class="hover:text-blue-400"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </div>

    <!-- Header & Navbar -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <!-- Logo Area (Simplified for layout) -->
        <div class="container mx-auto px-4 py-4 flex flex-col md:flex-row justify-between items-center">
            <!-- Logo Placeholder -->
            <div class="flex flex-col items-center mb-4 md:mb-0">
                <div class="text-red-700 text-3xl font-bold flex flex-col items-center">
                    <i class="fas fa-book-reader mb-1"></i>
                    <span class="text-xl tracking-widest uppercase">Góc Sách</span>
                </div>
                <span class="text-xs text-gray-500 tracking-wide">Read Book Group</span>
            </div>

            <!-- Banner Ads (Hidden on mobile for space) -->
            <div class="hidden md:block w-2/3 h-24 banner-gradient rounded-lg relative overflow-hidden text-white flex items-center justify-between px-8 mx-4">
                <div class="z-10">
                    <h2 class="text-2xl font-bold">SÁCH ĐỦ THỂ LOẠI</h2>
                    <p class="text-lg">Giá đủ khiến bạn WOW!</p>
                </div>
                <div class="z-10">
                    <button class="bg-white text-blue-600 px-4 py-2 rounded-full font-bold text-sm hover:bg-gray-100 transition">Truy cập Store.gocsach.vn</button>
                </div>
                <!-- Decorative circles -->
                <div class="absolute top-[-20px] left-[-20px] w-24 h-24 bg-white opacity-10 rounded-full"></div>
                <div class="absolute bottom-[-40px] right-[50px] w-32 h-32 bg-white opacity-10 rounded-full"></div>
            </div>
             <!-- Search & Cart (Mobile) -->
             <div class="md:hidden flex items-center space-x-4">
                <i class="fas fa-search text-lg"></i>
                <i class="fas fa-shopping-bag text-lg text-blue-500"></i>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="border-t border-gray-100">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center py-3 overflow-x-auto whitespace-nowrap">
                    <ul class="flex space-x-6 text-sm font-medium uppercase text-gray-700">
                        <li class="text-blue-600 border-b-2 border-blue-600"><a href="#">Trang Chủ</a></li>
                        <li class="hover:text-blue-600 cursor-pointer">Shop</li>
                        <li class="hover:text-blue-600 cursor-pointer group relative">
                            Thư Viện <i class="fas fa-chevron-down text-xs ml-1"></i>
                        </li>
                        <li class="hover:text-blue-600 cursor-pointer">Điểm Sách <i class="fas fa-chevron-down text-xs ml-1"></i></li>
                        <li class="hover:text-blue-600 cursor-pointer">Phong Cách Đọc <i class="fas fa-chevron-down text-xs ml-1"></i></li>
                        <li class="hover:text-blue-600 cursor-pointer">Người Thành Công <i class="fas fa-chevron-down text-xs ml-1"></i></li>
                        <li class="hover:text-blue-600 cursor-pointer">Từ Sách Đến Đời <i class="fas fa-chevron-down text-xs ml-1"></i></li>
                        <li class="hover:text-blue-600 cursor-pointer">Sự Kiện <i class="fas fa-chevron-down text-xs ml-1"></i></li>
                    </ul>
                    <div class="hidden md:block">
                        <i class="fas fa-search text-gray-500 cursor-pointer hover:text-blue-600"></i>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content Area -->
    <main class="container mx-auto px-4 py-8">
        
        <!-- Section Title (Hidden in mockup but good structure) -->
        <!-- <h2 class="text-xl font-bold mb-6 border-l-4 border-blue-500 pl-3">Mới Nhất</h2> -->

        <!-- Book Grid -->
        <div id="book-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- PHP Loop will replace this content -->
            <!-- JavaScript will render mock data here for preview -->
        </div>

    </main>

    <!-- Floating Cart Button -->
    <div class="fixed bottom-8 right-8 z-50">
        <div class="relative group">
            <button class="bg-blue-400 hover:bg-blue-500 text-white p-4 rounded-full shadow-lg transition transform hover:scale-110">
                <i class="fas fa-shopping-bag text-xl"></i>
            </button>
            <div class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full">3</div>
        </div>
        <div class="mt-4">
             <button class="bg-cyan-400 hover:bg-cyan-500 text-white p-4 rounded-full shadow-lg transition transform hover:scale-110">
                <i class="fas fa-book-open text-xl"></i>
            </button>
        </div>
    </div>

    <!-- Footer Simple -->
    <footer class="bg-gray-100 mt-12 py-8 border-t">
        <div class="container mx-auto px-4 text-center text-gray-500 text-sm">
            <p>&copy; 2025 Góc sách - Ask Read Group. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // MOCK DATA: Dữ liệu giả lập thay cho Database MySQL để xem trước giao diện
        // Khi dùng PHP, bạn sẽ xóa phần này và thay bằng vòng lặp fetch dữ liệu
        const books = [
            {
                id: 1,
                title: "Khám Phá Cách Học Nghe IELTS Hiệu Quả Với Hackers IELTS Listening",
                category: "Ngoại Ngữ",
                author: "An Thi",
                date: "06/06/2025",
                image: "https://file.hstatic.net/200000287664/article/bia_hackers_ielts_listening_basic_fd72f8876c6c49889602492f1532057d_1024x1024.jpg", // Placeholder URL
                link: "#"
            },
            {
                id: 2,
                title: "Câu Chuyện Nghệ Thuật: Hành Trình Đầy Cảm Hứng",
                category: "Nghệ Thuật",
                author: "Thanh Xuân",
                date: "06/06/2025",
                image: "https://salt.tikicdn.com/cache/w1200/ts/product/00/c7/2b/2436d4bc225c56c80516b3464531853a.jpg", 
                link: "#"
            },
            {
                id: 3,
                title: "Trí Tuệ Xúc Cảm Qua Bộ HBR Đặc Sắc",
                category: "Kinh Doanh",
                author: "hongcam",
                date: "06/06/2025",
                image: "https://bizweb.dktcdn.net/100/363/455/products/tri-tue-xuc-cam-1-987114d5-86f3-4e80-87a3-e2e4b785d1d6.jpg?v=1705634591600",
                link: "#"
            },
            {
                id: 4,
                title: "Kinh Thánh Tân Ước: Hành Trình Tâm Linh Đầy Ý Nghĩa",
                category: "Lịch Sử - Văn Hóa",
                author: "Trang Tran",
                date: "06/06/2025",
                image: "https://salt.tikicdn.com/cache/w1200/ts/product/bc/50/be/a2608d8172900224683058866e4a2e5d.png",
                link: "#"
            }
        ];

        // Function to render books
        const grid = document.getElementById('book-grid');
        
        books.forEach(book => {
            const card = document.createElement('div');
            card.className = "flex flex-col group cursor-pointer";
            card.innerHTML = `
                <div class="overflow-hidden rounded-md mb-3 relative">
                    <img src="${book.image}" alt="${book.title}" class="w-full h-64 object-cover transform transition duration-500 group-hover:scale-105" onerror="this.src='https://via.placeholder.com/300x400?text=Book+Image'">
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition duration-300"></div>
                </div>
                <div class="flex items-center text-xs text-gray-500 mb-2 space-x-2">
                    <span class="text-blue-600 font-medium uppercase">${book.category}</span>
                    <span class="text-gray-300">|</span>
                    <span>${book.author}</span>
                    <span class="text-gray-300">|</span>
                    <span>${book.date}</span>
                </div>
                <h3 class="text-lg font-bold leading-tight group-hover:text-blue-600 transition duration-300 line-clamp-2">
                    <a href="${book.link}">${book.title}</a>
                </h3>
            `;
            grid.appendChild(card);
        });

        // Set current date
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        // document.getElementById('current-date').textContent = new Date().toLocaleDateString('vi-VN', options);
    </script>
</body>
</html>