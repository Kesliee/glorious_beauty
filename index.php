<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glorious Beauty | Luxury Cosmetics</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body>

<!-- NAVBAR -->
<header>
    <div class="logo">Glorious Beauty</div>
    <nav>
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#products">Products</a>
        <a href="#gallery">Gallery</a>
        <a href="#faq">FAQ</a>
        <a href="#contact">Contact</a>
    </nav>
    <div class="header-icons">
        <a href="login.php" title="Admin Login" style="color: inherit; text-decoration: none;"><i class="fas fa-user-lock"></i></a>
        <button id="darkMode"><i class="fas fa-moon"></i></button>
    </div>
</header>

<!-- HERO SECTION -->
<section class="hero" id="home">
    <div class="hero-content">
        <h1>Reveal Your Inner Glow</h1>
        <p>Luxury skincare and premium cosmetics designed to enhance your natural beauty.</p>
        <a href="#products" class="btn">Explore Collection</a>
    </div>
</section>

<!-- PRODUCTS SECTION -->
<section id="products" class="products">
    <h2>Featured Products</h2>
    <input type="text" id="searchInput" placeholder="Search products...">

    <div class="categories">
        <button class="filter active" data-filter="all">All</button>
        <button class="filter" data-filter="skincare">Skincare</button>
        <button class="filter" data-filter="makeup">Makeup</button>
        <button class="filter" data-filter="fragrance">Fragrance</button>
    </div>

    <div class="product-grid">
    <?php
    try {
        $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
        while ($row = $stmt->fetch()) {
            ?>
            <div class="card <?= htmlspecialchars($row['category']) ?>">
                <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                <h3><?= htmlspecialchars($row['name']) ?></h3>
                <p>$<?= number_format((float)$row['price'], 2) ?></p>
            </div>
            <?php
        }
    } catch (PDOException $e) {
        echo "<p style='color: red; text-align: center; grid-column: 1/-1;'>Failed to load products database.</p>";
    }
    ?>
    </div>
</section>

<!-- GALLERY SECTION -->
<section id="gallery">
    <h2>Beauty Gallery</h2>
    <div class="gallery">
        <img src="images/gallery1.jpg" class="gallery-img" alt="Argan Skincare">
        <img src="images/gallery2.jpg" class="gallery-img" alt="Luxury Perfume">
        <img src="images/gallery3.jpg" class="gallery-img" alt="Beauty Sponges">
        <img src="images/gallery4.jpg" class="gallery-img" alt="Makeup Brushes">
        <img src="images/gallery5.jpg" class="gallery-img" alt="Face Cream">
        <img src="images/gallery6.jpg" class="gallery-img" alt="Rose Perfume">
        <img src="images/cleanser.jpg" class="gallery-img" alt="Skincare">
        <img src="images/foundation.jpg" class="gallery-img" alt="Foundation">
        <img src="images/lipstick.jpg" class="gallery-img" alt="Velvet lipstick">
    </div>
</section>

<!-- LIGHTBOX -->
<div id="lightbox">
    <span id="close">&times;</span>
    <img id="lightboxImage" alt="Enlarged View">
</div>

<!-- CONTACT SECTION -->
<section id="contact">
    <h2>Contact Us</h2>
    <?php if (isset($_GET['success'])): ?>
        <p style="color: green; text-align: center; font-weight: bold;">Message sent successfully!</p>
    <?php endif; ?>
    <form action="contact.php" method="post">
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <textarea name="message" placeholder="Message" required></textarea>
        <button type="submit">Send Message</button>
    </form>
</section>

<!-- FOOTER -->
<footer>
    <p class="copyright">© 2026 Glorious Beauty. All Rights Reserved.</p>
</footer>

<script src="script.js"></script>
</body>
</html>