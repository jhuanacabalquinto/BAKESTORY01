<?php include 'includes/header.php'; ?>

 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    /* ===== General Styles ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    background-color: #FFF8DC; /* Cornsilk background */
    color: #8B4513; /* SaddleBrown text */
    line-height: 1.6;
}

/* ===== Navbar ===== */
nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 50px;
    background-color: #8B4513; /* SaddleBrown */
    color: #FFF8DC;
}

nav .logo a {
    font-size: 24px;
    font-weight: bold;
    color: #FFF8DC;
    text-decoration: none;
}

nav ul {
    list-style: none;
    display: flex;
    gap: 25px;
}

nav ul li a {
    color: #FFF8DC;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

nav ul li a:hover {
    color: #D2B48C; /* Tan hover */
}

/* ===== Hero Section ===== */
.hero {
    text-align: center;
    padding: 80px 20px;
    background: url('../images/banner/banner1.jpg') no-repeat center center/cover;
    color: #8B4513;
}

.hero h1 {
    font-size: 48px;
    margin-bottom: 20px;
    color: #8B4513;
}

.hero p {
    font-size: 20px;
    color: #8B4513;
}

/* ===== Sections ===== */
section {
    padding: 60px 20px;
    max-width: 1200px;
    margin: 0 auto;
}

section h1,
section h2 {
    text-align: center;
    margin-bottom: 40px;
    color: #8B4513;
}

/* Best Sellers Section */
.best-sellers {
    padding: 50px 20px;
    background-color: #fff3e6;
    text-align: center;
}

.best-sellers .container {
    max-width: 1100px;
    margin: auto;
}

.best-sellers h1 {
    font-size: 2.5rem;
    color: #ff6f61;
    margin-bottom: 10px;
}

.best-sellers p {
    font-size: 1.2rem;
    margin-bottom: 40px;
    color: #555;
}

.products {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}

.product-card {
    background-color: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s;
}

.product-card:hover {
    transform: translateY(-5px);
}

.product-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.product-card h2 {
    font-size: 1.5rem;
    color: #ff6f61;
    margin: 15px 0 10px 0;
}

.product-card p {
    font-size: 1rem;
    color: #555;
    padding: 0 10px;
    margin-bottom: 10px;
}

.product-card .price {
    font-size: 1.2rem;
    font-weight: bold;
    color: #e65c4f;
    margin-bottom: 15px;
    display: block;
}

/* Packages Section */
.packages-section {
    padding: 50px 20px;
    background-color: #fff3e6;
    text-align: center;
}

.packages-section .container {
    max-width: 1100px;
    margin: auto;
}

.packages-section h1 {
    font-size: 2.5rem;
    color: #ff6f61;
    margin-bottom: 10px;
}

.packages-section p {
    font-size: 1.2rem;
    margin-bottom: 40px;
    color: #555;
}

.packages {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}

.package-card {
    background-color: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s;
}

.package-card:hover {
    transform: translateY(-5px);
}

.package-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.package-card h2 {
    font-size: 1.5rem;
    color: #ff6f61;
    margin: 15px 0 10px 0;
}

.package-card p {
    font-size: 1rem;
    color: #555;
    padding: 0 10px;
    margin-bottom: 10px;
}

.package-card .price {
    font-size: 1.2rem;
    font-weight: bold;
    color: #e65c4f;
    margin-bottom: 15px;
    display: block;
}

/* Gallery Section */
.gallery-section {
    padding: 50px 20px;
    background-color: #fff8f0;
    text-align: center;
}

.gallery-section .container {
    max-width: 1100px;
    margin: auto;
}

.gallery-section h1 {
    font-size: 2.5rem;
    color: #ff6f61;
    margin-bottom: 10px;
}

.gallery-section p {
    font-size: 1.2rem;
    margin-bottom: 40px;
    color: #555;
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.gallery-item {
    overflow: hidden;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s;
}

.gallery-item img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    transition: transform 0.3s;
}

.gallery-item:hover img {
    transform: scale(1.05);
}

.gallery-item:hover {
    transform: translateY(-5px);
}


/* ===== Auth Form (Login/Register) ===== */
.auth-form {
    max-width: 400px;
    margin: 80px auto;
    background-color: #FFF8DC; /* Cornsilk */
    padding: 40px 30px;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(139,69,19,0.2);
    text-align: center;
}

.auth-form h1 {
    color: #8B4513;
    margin-bottom: 30px;
    font-size: 28px;
}

.auth-form input {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    border: 2px solid #8B4513;
    border-radius: 8px;
    font-size: 16px;
}

.auth-form button {
    width: 100%;
    padding: 12px;
    background-color: #8B4513; /* SaddleBrown */
    color: #FFF8DC;
    font-size: 18px;
    font-weight: bold;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.auth-form button:hover {
    background-color: #D2B48C; /* Tan hover */
}

.auth-form .error {
    color: red;
    margin-bottom: 15px;
}

.auth-form .register-link {
    margin-top: 15px;
    font-size: 14px;
}

.auth-form .register-link a {
    color: #8B4513;
    text-decoration: none;
    font-weight: bold;
}

.auth-form .register-link a:hover {
    text-decoration: underline;
}

/* ===== Contact Form ===== */
.contact-form {
    max-width: 600px;
    margin: 0 auto;
    background-color: #FFF8DC;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(139,69,19,0.2);
    text-align: center;
}

.contact-form input,
.contact-form textarea {
    padding: 12px;
    border: 2px solid #8B4513;
    border-radius: 8px;
    font-size: 16px;
    width: 100%;
    margin-bottom: 20px;
}

.contact-form textarea {
    resize: vertical;
    min-height: 120px;
}

.contact-form button {
    padding: 12px;
    background-color: #8B4513;
    color: #FFF8DC;
    font-size: 18px;
    font-weight: bold;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

.contact-form button:hover {
    background-color: #D2B48C;
}

.contact-form .success {
    color: green;
    font-weight: bold;
    text-align: center;
    margin-bottom: 20px;
}

/* ===== Footer ===== */
footer {
    text-align: center;
    padding: 20px;
    background-color: #8B4513;
    color: #FFF8DC;
}

/* ===== Responsive ===== */
@media (max-width: 768px) {
    nav {
        flex-direction: column;
        gap: 10px;
    }

    .hero h1 {
        font-size: 36px;
    }

    .hero p {
        font-size: 16px;
    }

    .products,
    .packages-list {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }

    .auth-form,
    .contact-form {
        padding: 25px 15px;
    }
}

@media (max-width: 480px) {
    .hero h1 {
        font-size: 28px;
    }

    .hero p {
        font-size: 14px;
    }
}

</style>

<section class="hero">
    <h1>Welcome to BakeStory</h1>
    <p>Your favorite bakery for cakes, cupcakes, and pastries!</p>
</section>

   <!-- Best Sellers Section -->
    <section class="best-sellers">
        <div class="container">
            <h1>Our Best Sellers</h1>
            <p>Check out our most loved treats by our customers!</p>

            <div class="products">
                <!-- Product 1 -->
                <div class="product-card">
                    <img src="assets/images/cake1.jpg" alt="Chocolate Cake">
                    <h2>Chocolate Cake</h2>
                    <p>Rich and moist chocolate cake topped with creamy ganache.</p>
                    <span class="price">$25.00</span>
                </div>

                <!-- Product 2 -->
                <div class="product-card">
                    <img src="assets/images/cake2.jpg" alt="Red Velvet Cake">
                    <h2>Red Velvet Cake</h2>
                    <p>Classic red velvet with cream cheese frosting.</p>
                    <span class="price">$28.00</span>
                </div>

                <!-- Product 3 -->
                <div class="product-card">
                    <img src="assets/images/cupcake1.jpg" alt="Vanilla Cupcakes">
                    <h2>Vanilla Cupcakes</h2>
                    <p>Soft vanilla cupcakes with colorful buttercream icing.</p>
                    <span class="price">$15.00 (6 pcs)</span>
                </div>

                <!-- Product 4 -->
                <div class="product-card">
                    <img src="assets/images/brownie1.jpg" alt="Fudge Brownies">
                    <h2>Fudge Brownies</h2>
                    <p>Decadent chocolate brownies with a fudgy center.</p>
                    <span class="price">$18.00 (6 pcs)</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Packages Section -->
    <section class="packages-section">
        <div class="container">
            <h1>Our Packages</h1>
            <p>Perfect combinations for birthdays, weddings, and celebrations!</p>

            <div class="packages">
                <!-- Package 1 -->
                <div class="package-card">
                    <img src="assets/images/package1.jpg" alt="Birthday Package">
                    <h2>Birthday Delight</h2>
                    <p>Includes a chocolate cake, 6 cupcakes, and party decorations.</p>
                    <span class="price">$50.00</span>
                </div>

                <!-- Package 2 -->
                <div class="package-card">
                    <img src="assets/images/package2.jpg" alt="Wedding Package">
                    <h2>Wedding Special</h2>
                    <p>A three-tiered cake, assorted pastries, and elegant cake topper.</p>
                    <span class="price">$150.00</span>
                </div>

                <!-- Package 3 -->
                <div class="package-card">
                    <img src="assets/images/package3.jpg" alt="Snack Package">
                    <h2>Snack Pack</h2>
                    <p>A mix of brownies, cookies, and cupcakes perfect for gatherings.</p>
                    <span class="price">$35.00</span>
                </div>

                <!-- Package 4 -->
                <div class="package-card">
                    <img src="assets/images/package4.jpg" alt="Celebration Package">
                    <h2>Celebration Combo</h2>
                    <p>Cake, pastries, cupcakes, and drinks for small parties.</p>
                    <span class="price">$70.00</span>
                </div>
            </div>
        </div>
    </section>

        <!-- Gallery Section -->
    <section class="gallery-section">
        <div class="container">
            <h1>Gallery</h1>
            <p>Feast your eyes on our delicious creations!</p>

            <div class="gallery-grid">
                <div class="gallery-item">
                    <img src="assets/images/gallery1.jpg" alt="Chocolate Cake">
                </div>
                <div class="gallery-item">
                    <img src="assets/images/gallery2.jpg" alt="Red Velvet Cake">
                </div>
                <div class="gallery-item">
                    <img src="assets/images/gallery3.jpg" alt="Cupcakes">
                </div>
                <div class="gallery-item">
                    <img src="assets/images/gallery4.jpg" alt="Brownies">
                </div>
                <div class="gallery-item">
                    <img src="assets/images/gallery5.jpg" alt="Wedding Cake">
                </div>
                <div class="gallery-item">
                    <img src="assets/images/gallery6.jpg" alt="Pastries">
                </div>
            </div>
        </div>
    </section>

<section class="contact-form">
    <h2>Contact Us</h2>
    <form method="POST" action="contact.php">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <input type="text" name="subject" placeholder="Subject">
        <textarea name="message" placeholder="Message" required></textarea>
        <button type="submit">Send Message</button>
    </form>
</section>

<?php include 'includes/footer.php'; ?>
