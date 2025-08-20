<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NgertiRasa - Kulit Ayam Crispy Terbaik</title>
    <style>
        /* Reset CSS */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            color: #333;
            line-height: 1.6;
            background-color: #fff8e1;
        }
        
        /* Header */
        header {
            background-color: #e65100;
            padding: 1rem;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }
        
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .logo {
            display: flex;
            align-items: center;
        }
        
        .logo h1 {
            color: white;
            font-size: 1.8rem;
            margin-left: 10px;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
        }
        
        .nav-links li {
            margin-left: 1.5rem;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .nav-links a:hover {
            color: #ffcc80;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="%23e65100" opacity="0.2"/></svg>');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 0 1rem;
        }
        
        .hero-content {
            max-width: 800px;
        }
        
        .hero h2 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }
        
        .btn {
            display: inline-block;
            background-color: #e65100;
            color: white;
            padding: 0.8rem 2rem;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid #e65100;
        }
        
        .btn:hover {
            background-color: transparent;
            color: #e65100;
        }
        
        /* About Section */
        .about {
            padding: 5rem 1rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .section-title h2 {
            font-size: 2.5rem;
            color: #e65100;
            margin-bottom: 1rem;
        }
        
        .section-title p {
            color: #666;
            max-width: 700px;
            margin: 0 auto;
        }
        
        .about-content {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 2rem;
        }
        
        .about-text {
            flex: 1;
            min-width: 300px;
        }
        
        .about-image {
            flex: 1;
            min-width: 300px;
            height: 400px;
            background-color: #f5f5f5;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        /* Products Section */
        .products {
            background-color: #f5f5f5;
            padding: 5rem 1rem;
        }
        
        .products-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
        }
        
        .product-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
        }
        
        .product-image {
            height: 200px;
            background-color: #ffcc80;
        }
        
        .product-info {
            padding: 1.5rem;
        }
        
        .product-info h3 {
            margin-bottom: 0.5rem;
            color: #e65100;
        }
        
        .product-info p {
            color: #666;
            margin-bottom: 1rem;
        }
        
        .price {
            font-weight: 600;
            color: #e65100;
            font-size: 1.2rem;
        }
        
        /* Testimonials */
        .testimonials {
            padding: 5rem 1rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .testimonial-card {
            background-color: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .testimonial-text {
            margin-bottom: 1rem;
            font-style: italic;
        }
        
        .testimonial-author {
            font-weight: 600;
            color: #e65100;
        }
        
        /* Contact Section */
        .contact {
            background-color: #f5f5f5;
            padding: 5rem 1rem;
        }
        
        .contact-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
        }
        
        .contact-info {
            flex: 1;
            min-width: 300px;
        }
        
        .contact-info h3 {
            color: #e65100;
            margin-bottom: 1.5rem;
        }
        
        .contact-detail {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .contact-icon {
            width: 40px;
            height: 40px;
            background-color: #e65100;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            color: white;
        }
        
        .contact-form {
            flex: 1;
            min-width: 300px;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        
        .form-group textarea {
            height: 150px;
        }
        
        /* Footer */
        footer {
            background-color: #333;
            color: white;
            padding: 3rem 1rem;
            text-align: center;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .social-links {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin: 2rem 0;
        }
        
        .social-icon {
            width: 40px;
            height: 40px;
            background-color: #e65100;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            transform: translateY(-5px);
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .hero h2 {
                font-size: 2rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <nav class="navbar">
            <div class="logo">
                <h1>NgertiRasa</h1>
            </div>
            <ul class="nav-links">
                <li><a href="#home">Beranda</a></li>
                <li><a href="#about">Tentang</a></li>
                <li><a href="#products">Produk</a></li>
                <li><a href="#testimonials">Testimoni</a></li>
                <li><a href="#contact">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <h2>Kulit Ayam Crispy Terlezat</h2>
            <p>Dibuat dengan bahan pilihan dan rempah-rempah asli Indonesia, menghasilkan cita rasa yang membuat ketagihan</p>
            <a href="#products" class="btn">Lihat Produk Kami</a>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="section-title">
            <h2>Tentang NgertiRasa</h2>
            <p>Menghadirkan kenikmatan kulit ayam crispy dengan cita rasa yang tak terlupakan</p>
        </div>
        <div class="about-content">
            <div class="about-text">
               <p>NgertiRasa adalah brand kuliner yang menghadirkan camilan kulit ayam krispi dengan rasa gurih, renyah, dan bumbu khas yang bikin ketagihan. Dibuat dari bahan pilihan dan diolah secara higienis, setiap gigitan menghadirkan pengalaman ngemil yang lebih seru. Dengan berbagai varian rasa kekinian, NgertiRasa cocok jadi teman santai, kumpul bareng teman, maupun camilan favorit keluarga.</p>
            </div>
            <div class="about-image">
                <!-- Placeholder for about image -->
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products" id="products">
        <div class="products-container">
            <div class="section-title">
                <h2>Produk Kami</h2>
                <p>Berbagai varian rasa kulit ayam crispy yang siap memanjakan lidah Anda</p>
            </div>
            <div class="product-grid">
                <div class="product-card">
                    <div class="product-image"></div>
                    <div class="product-info">
                        <h3>Original Crispy</h3>
                        <p>Kulit ayam crispy dengan rasa original yang gurih dan renyah</p>
                        <p class="price">Rp 15.000</p>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image"></div>
                    <div class="product-info">
                        <h3>Spicy Level 1</h3>
                        <p>Kulit ayam crispy dengan level pedas yang pas untuk pecinta rasa pedas</p>
                        <p class="price">Rp 17.000</p>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image"></div>
                    <div class="product-info">
                        <h3>Extra Hot</h3>
                        <p>Untuk yang menyukai tantangan, level pedas maksimal yang bikin nagih</p>
                        <p class="price">Rp 17.000</p>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image"></div>
                    <div class="product-info">
                        <h3>BBQ Manis</h3>
                        <p>Perpaduan rasa manis dan gurih dengan aroma barbecue yang menggoda</p>
                        <p class="price">Rp 18.000</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials" id="testimonials">
        <div class="section-title">
            <h2>Testimoni Pelanggan</h2>
            <p>Apa kata mereka yang sudah mencoba produk NgertiRasa</p>
        </div>
        <div class="testimonial-grid">
            <div class="testimonial-card">
                <p class="testimonial-text">"Rasanya benar-benar bikin ketagihan! Kriuk-kriuknya pas dan bumbunya meresap sampai ke dalam. Favorite banget!"</p>
                <p class="testimonial-author">- Dani, Bandung</p>
            </div>
            <div class="testimonial-card">
                <p class="testimonial-text">"Pedasnya itu nendang banget, tapi tetap enak dan gak bikin eneg. Cocok buat temen nongkrong atau nonton film."</p>
                <p class="testimonial-author">- Sari, Jakarta</p>
            </div>
            <div class="testimonial-card">
                <p class="testimonial-text">"Kualitasnya konsisten, setiap beli selalu fresh dan renyah. Packagingnya juga rapi, sampai dengan aman."</p>
                <p class="testimonial-author">- Rendra, Surabaya</p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="contact-container">
            <div class="contact-info">
                <h3>Hubungi Kami</h3>
                <div class="contact-detail">
                    <div class="contact-icon">📱</div>
                    <p>+62 812-3456-7890</p>
                </div>
                <div class="contact-detail">
                    <div class="contact-icon">📧</div>
                    <p>info@ngertirasa.com</p>
                </div>
                <div class="contact-detail">
                    <div class="contact-icon">📍</div>
                    <p>Jl. Rasa Nagih No. 123, Bandung, Jawa Barat</p>
                </div>
            </div>
            <div class="contact-form">
                <h3>Kirim Pesan</h3>
                <form>
                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input type="text" id="name" placeholder="Nama Anda">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" placeholder="Email Anda">
                    </div>
                    <div class="form-group">
                        <label for="message">Pesan</label>
                        <textarea id="message" placeholder="Tulis pesan Anda"></textarea>
                    </div>
                    <button type="submit" class="btn">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <h2>NgertiRasa</h2>
            <p>Kulit Ayam Crispy dengan Rasa yang Tak Terlupakan</p>
            <div class="social-links">
                <a href="#" class="social-icon">FB</a>
                <a href="#" class="social-icon">IG</a>
                <a href="#" class="social-icon">TW</a>
                <a href="#" class="social-icon">WA</a>
            </div>
            <p>&copy; 2023 NgertiRasa. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>