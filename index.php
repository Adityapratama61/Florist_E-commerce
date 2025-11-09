<?php
// index.php
// Include file koneksi database
require_once 'config/koneksi.php';

// Query untuk mengambil produk (maksimal 8 produk untuk ditampilkan)
$query_produk = "SELECT * FROM produk ORDER BY created_at DESC LIMIT 8";
$result_produk = mysqli_query($conn, $query_produk);

// Cek apakah ada parameter pencarian
$keyword = '';
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $keyword = escape_string($_GET['search']);
    $query_produk = "SELECT * FROM produk WHERE nama_produk LIKE '%$keyword%' OR deskripsi LIKE '%$keyword%' ORDER BY created_at DESC";
    $result_produk = mysqli_query($conn, $query_produk);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Florist - Nature's Beauty Delivered</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="assets/js/script.js"></script>
</head>
<body>
    <!-- Header Section Start -->
    <header>
        <div class="main-container">
            <div class="nav">
                <div class="logo"><a href="index.php"><img src="assets/image/Logo.png" alt="logo-ap"></a></div>
                <nav class="navbar">
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#plant-services">About Us</a></li>
                        <li><a href="#gallery">Gallery</a></li>
                        <li><a href="#blog-sect">Blog</a></li>
                        <li><a href="admin/login.php"><i class="fa-solid fa-user"></i></a></li>
                        <li><a href="#"><i class="fa-solid fa-cart-shopping"></i></a></li>
                    </ul>
                </nav>
            </div>
        </div>
     </header>
    <!-- Header Section End -->

    <!-- Section 1 -->
    <section id="home">
        <div class="title">
            <h3>Nature's Beauty Delivered to You</h3>
            <h1>Nature's beauty is just a click away with our online flower and plant shop. We offer a <br> wide variety of flowers that will bring a touch of nature to your home!</h1>
            <button class="btn-1">Book Now</button>
            <button class="btn-2"><i class="fa-regular fa-circle-play"></i> Watch Video</button>
        </div>
    </section>
    <!-- Section end 1 -->

    <!-- Section 2 -->
     <section id="plant-services">
        <div class="services-intro">
            <div class="intro-heading">
                <h2>We Help Choose The Most Suitable Plants For You</h2>
            </div>
            <div class="intro-desc">
                <p>Our selection includes a wide variety of flowers, from classic roses to exotic orchids, as well as a variety of lush indoor and outdoor plants and also offer unique floral arrangements that are perfect for any occasion, whether you're looking to brighten up your home or send a thoughtful gift. </p>
            </div>
        </div>
        <div class="services-cards">
            <div class="card">
                <img src="assets/image/icon/Indoor_Plant.png" alt="indoor">
                <h3>Indoor Plants</h3>
                <p>Bring the beauty of nature to your outdoor spaces with our wide selection of outdoor plants</p>
            </div>

            <div class="card card-highlight">
                <img src="assets/image/icon/Outdoor_Plant.png" alt="outdoor">
                <h3>Outdoor Plants</h3>
                <p>Bring a touch of greenery to your living spaces with our collection of indoor plants, perfect for purifying the air and adding a natural touch to your home.</p>
            </div>

            <div class="card">
                <img src="assets/image/icon/Bamboo 257.png" alt="pots">
                <h3>Plants Pots</h3>
                <p>Add a touch of style to your indoor or outdoor spaces with our collection of pots plants, available in a variety of sizes and designs to fit any decor</p>
            </div>
        </div>
     </section>
    <!-- End Of Section 2 -->

    <!-- Start of Section 3 - PRODUK DINAMIS -->
     <section class="product-grid">
    <h2>What We Offer To You</h2>
    
    <!-- Form Pencarian -->
    <div style="text-align: center; margin-bottom: 30px;">
        <form method="GET" action="index.php#produk" style="display: inline-flex; gap: 10px; max-width: 500px;">
            <input type="text" name="search" placeholder="Cari produk..." value="<?= htmlspecialchars($keyword) ?>" 
                   style="flex: 1; padding: 10px 15px; border: 2px solid #3a7d5a; border-radius: 6px; font-size: 1rem;">
            <button type="submit" style="padding: 10px 25px; background: #3a7d5a; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">
                <i class="fa fa-search"></i> Cari
            </button>
            <?php if ($keyword): ?>
                <a href="index.php#produk" style="padding: 10px 20px; background: #ddd; color: #333; border-radius: 6px; text-decoration: none; display: flex; align-items: center;">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="grid-container" id="produk">
        <?php 
        // Cek apakah ada data produk
        if (mysqli_num_rows($result_produk) > 0) {
            // Loop menampilkan setiap produk
            while ($produk = mysqli_fetch_assoc($result_produk)) {
        ?>
        <div class="product-card">
            <div class="card-image-container">
                <!-- Gambar produk dari database atau default jika kosong -->
                <img src="upload/<?= !empty($produk['gambar']) ? htmlspecialchars($produk['gambar']) : 'default.png' ?>" 
                     alt="<?= htmlspecialchars($produk['nama_produk']) ?>">
                <div class="wishlist-icon">
                    <i class="far fa-heart"></i>
                </div>
            </div>
            <div class="card-info">
                <div class="info-left">
                    <!-- Nama produk dari database -->
                    <h3><?= htmlspecialchars($produk['nama_produk']) ?></h3>
                    <div class="price">
                        <!-- Harga lama (jika ada) -->
                        <?php if ($produk['harga_lama'] > 0): ?>
                            <del>$<?= number_format($produk['harga_lama'], 0) ?></del>
                        <?php endif; ?>
                        <!-- Harga baru -->
                        <strong>$<?= number_format($produk['harga_baru'], 0) ?></strong>
                    </div>
                </div>
                <a href="#" class="buy-button">Buy Now</a>
            </div>
        </div>
        <?php 
            }
        } else {
            // Jika tidak ada produk
            echo '<p style="grid-column: 1 / -1; text-align: center; color: #999; padding: 40px;">Produk tidak ditemukan.</p>';
        }
        ?>
        
        <!-- Tombol View More -->
        <button class="btn-3" onclick="window.location.href='produk.php'">View More</button>
    </div>
</section>
    <!-- End of Section 3 -->

    <!-- Start of Section 4 -->
     <section id="gallery">
        <div class="title">
            <h2>Our Gallery View</h2>
        </div>
        <div class="gallery-grid">
            <div class="gallery-item">
                <img src="assets/image/gallery/g1.png" alt="Indoor plants collection">
            </div>
            <div class="gallery-item">
                <img src="assets/image/gallery/g2.png" alt="Wall plants decoration">
            </div>
            <div class="gallery-item">
                <img src="assets/image/gallery/g3.png" alt="Office desk with plants">
            </div>
            <div class="gallery-item">
                <img src="assets/image/gallery/g4 .png" alt="Monstera plant indoor">
            </div>
            <div class="gallery-item">
                <img src="assets/image/gallery/g5.png" alt="Office greenhouse">
            </div>
        </div>
     </section>
     <!-- End of Section 4 -->
     
      <!-- Start of Section 5 -->
       <section id="mail">
        <div class="signup-content">
        <div class="signup-text">
            <h2>Enter Your Email Address For Our Mailing Promo Or Other Interesting Things</h2>
        </div>
        
        <div class="signup-form-wrapper">
            <form class="email-form" action="#">
                <input type="email" placeholder="Enter your email" required>
                <button type="submit">Submit</button>
            </form>
        </div>
    </div>
       </section>
       <!-- End of Section 5 -->
       
        <!-- Start of section 6 -->
         <section id="blog-sect">
            <div class="blog-title">
                <h2>Interesting Blog To Read</h2>
            </div>
            <div class="blog-grid">
                <div class="blog-card">
                    <img src="assets/image/blog/blog-1.png" alt="Woman working at desk with plants">
                    <div class="card-content">
                        <h3>More productive with an atmosphere of greenery</h3>
                        <p>An atmosphere of greenery can increase productivity in the workplace. Studies show that plants improve air quality and decrease stress...</p>
                
                    <div class="card-footer">
                        <span class="date-info">
                            <i class="far fa-calendar"></i> January 20, 2023
                        </span>
                            <a href="#" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                    </div>
                </div>
                <div class="blog-card">
                    <img src="assets/image/blog/blog-2.png" alt="Woman working at desk with plants">
                    <div class="card-content">
                        <h3>More productive with an atmosphere of greenery</h3>
                        <p>An atmosphere of greenery can increase productivity in the workplace. Studies show that plants improve air quality and decrease stress...</p>
                
                    <div class="card-footer">
                        <span class="date-info">
                            <i class="far fa-calendar"></i> January 20, 2023
                        </span>
                            <a href="#" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                    </div>
                </div>
                <div class="blog-card">
                    <img src="assets/image/blog/blog-3.png" alt="Woman working at desk with plants">
                    <div class="card-content">
                        <h3>More productive with an atmosphere of greenery</h3>
                        <p>An atmosphere of greenery can increase productivity in the workplace. Studies show that plants improve air quality and decrease stress...</p>
                
                    <div class="card-footer">
                        <span class="date-info">
                            <i class="far fa-calendar"></i> January 20, 2023
                        </span>
                            <a href="#" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                    </div>
                </div>
            </div>
         </section>
        <!-- End of Section 6 -->
        
        <!-- Footer -->
         <footer class="site-footer">
    <div class="footer-container">
        <h2>Feel free to contact us</h2>

        <div class="social-links">
            <a href="#" aria-label="Instagram">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="#" aria-label="Facebook">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#" aria-label="Twitter">
                <i class="fab fa-twitter"></i>
            </a>
        </div>

        <nav class="footer-nav">
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Plants</a></li>
                <li><a href="#">Delivery</a></li>
                <li><a href="#">Blog</a></li>
                <li><a href="#">Contact Us</a></li>
            </ul>
        </nav>
    </div>
</footer>
         <!-- End of Footer -->
</body>
</html>