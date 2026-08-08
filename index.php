<?php
// Restaurant data
$restaurant = [
    'name' => 'Tafran Fast Food',
    'tagline' => 'तफरान फास्ट फूड',
    'phone' => '077388 88393',
    'address' => 'Gate no 8, Shop No 667, Malvani Rd, Malvani, Malad West, Mumbai - 400095',
    'hours' => 'Opens 12 PM Daily',
    'price_range' => '₹200–400 per person',
    'rating' => '2.9',
    'reviews' => 82,
];

$menu_items = [
    ['name' => 'Koliwada Chicken Chilly', 'price' => 180, 'category' => 'Starters', 'emoji' => '🌶️', 'desc' => 'Crispy fried chicken with bold Koliwada spices'],
    ['name' => 'Fried Noodles', 'price' => 120, 'category' => 'Noodles', 'emoji' => '🍜', 'desc' => 'Tossed in our signature Schezwan chutney'],
    ['name' => 'Chicken Soup', 'price' => 100, 'category' => 'Soups', 'emoji' => '🍲', 'desc' => 'Hearty broth with tender chicken pieces'],
    ['name' => 'Schezwan Pizza', 'price' => 220, 'category' => 'Pizza', 'emoji' => '🍕', 'desc' => 'Fresh crust with spicy Schezwan base'],
    ['name' => 'Chicken Burger', 'price' => 150, 'category' => 'Burgers', 'emoji' => '🍔', 'desc' => 'Juicy patty with fresh veggies & sauces'],
    ['name' => 'Schezwan Chutney', 'price' => 30, 'category' => 'Extras', 'emoji' => '🥣', 'desc' => 'House-made spicy Schezwan condiment'],
];

$reviews = [
    ['name' => 'Ravi S.', 'stars' => 5, 'text' => 'I ordered at 1:30 AM, they delivered by 1:45 AM — with great taste and quality!', 'time' => '1 week ago'],
    ['name' => 'Priya M.', 'stars' => 4, 'text' => 'So tasty pizza... crust is very fresh. Will definitely order again!', 'time' => '2 weeks ago'],
    ['name' => 'Aakash', 'stars' => 4, 'text' => 'Late night delivery was surprisingly quick. The Schezwan noodles hit different at midnight.', 'time' => '1 month ago'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $restaurant['name'] ?> | Mumbai's Midnight Kitchen</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:ital,wght@0,300;0,400;0,600;1,300&family=Noto+Sans+Devanagari:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- PRELOADER -->
<div id="preloader">
    <div class="pre-logo">
        <span class="pre-t">T</span>
        <span class="pre-name">AFRAN</span>
    </div>
    <div class="pre-bar"><div class="pre-fill"></div></div>
</div>

<!-- PARTICLE CANVAS -->
<canvas id="particleCanvas"></canvas>

<!-- NAV -->
<nav id="navbar">
    <div class="nav-logo">
        <span class="logo-t">T</span>AFRAN
        <span class="logo-sub">फास्ट फूड</span>
    </div>
    <ul class="nav-links">
        <li><a href="#hero" class="nav-link">Home</a></li>
        <li><a href="#menu" class="nav-link">Menu</a></li>
        <li><a href="#about" class="nav-link">About</a></li>
        <li><a href="#reviews" class="nav-link">Reviews</a></li>
        <li><a href="#contact" class="nav-link">Contact</a></li>
    </ul>
    <a href="tel:<?= $restaurant['phone'] ?>" class="nav-cta">Order Now</a>
    <button class="hamburger" id="hamburger">&#9776;</button>
</nav>

<!-- HERO -->
<section id="hero">
    <div class="hero-3d-scene" id="heroScene">
        <div class="floating-food" id="floatBurger">🍔</div>
        <div class="floating-food" id="floatPizza">🍕</div>
        <div class="floating-food" id="floatNoodles">🍜</div>
        <div class="floating-food" id="floatChilli">🌶️</div>
        <div class="floating-food" id="floatSoup">🍲</div>
    </div>

    <div class="hero-content">
        <div class="hero-badge">Mumbai's Midnight Kitchen</div>
        <h1 class="hero-title">
            <span class="title-line tl-1">TAFRAN</span>
            <span class="title-line tl-2">FAST FOOD</span>
        </h1>
        <p class="hero-devanagari">तफरान फास्ट फूड</p>
        <p class="hero-sub">Delivering flavour since midnight · Malvani, Malad West</p>
        <div class="hero-actions">
            <a href="#menu" class="btn-primary">
                <span>Explore Menu</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
            <a href="tel:<?= $restaurant['phone'] ?>" class="btn-ghost">
                <span>📞 Call to Order</span>
            </a>
        </div>
        <div class="hero-stats">
            <div class="stat-pill">⭐ <?= $restaurant['rating'] ?>/5</div>
            <div class="stat-pill">💬 <?= $restaurant['reviews'] ?> Reviews</div>
            <div class="stat-pill">🕛 Open from 12 PM</div>
        </div>
    </div>

    <div class="hero-scroll-hint">
        <div class="scroll-mouse"></div>
        <span>Scroll</span>
    </div>
</section>

<!-- TICKER -->
<div class="ticker-wrap">
    <div class="ticker">
        <span>🌶️ Koliwada Chicken Chilly</span>
        <span>🍕 Fresh Crust Pizza</span>
        <span>🍜 Schezwan Fried Noodles</span>
        <span>🍲 Chicken Soup</span>
        <span>🚀 Fast Delivery</span>
        <span>💰 ₹200–₹400</span>
        <span>🌙 Open Late Night</span>
        <!-- repeat -->
        <span>🌶️ Koliwada Chicken Chilly</span>
        <span>🍕 Fresh Crust Pizza</span>
        <span>🍜 Schezwan Fried Noodles</span>
        <span>🍲 Chicken Soup</span>
        <span>🚀 Fast Delivery</span>
        <span>💰 ₹200–₹400</span>
        <span>🌙 Open Late Night</span>
    </div>
</div>

<!-- MENU SECTION -->
<section id="menu" class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-eyebrow">What We Serve</span>
            <h2 class="section-title">Our <em>Menu</em></h2>
        </div>

        <div class="menu-filter" id="menuFilter">
            <button class="filter-btn active" data-cat="all">All</button>
            <?php
            $cats = array_unique(array_column($menu_items, 'category'));
            foreach ($cats as $cat) {
                echo "<button class='filter-btn' data-cat='" . strtolower($cat) . "'>$cat</button>";
            }
            ?>
        </div>

        <div class="menu-grid" id="menuGrid">
            <?php foreach ($menu_items as $item): ?>
            <div class="menu-card" data-cat="<?= strtolower($item['category']) ?>">
                <div class="card-inner">
                    <div class="card-front">
                        <div class="card-emoji"><?= $item['emoji'] ?></div>
                        <div class="card-cat"><?= $item['category'] ?></div>
                        <h3 class="card-name"><?= $item['name'] ?></h3>
                        <p class="card-desc"><?= $item['desc'] ?></p>
                        <div class="card-footer">
                            <span class="card-price">₹<?= $item['price'] ?></span>
                            <button class="card-order" onclick="addToCart('<?= addslashes($item['name']) ?>', <?= $item['price'] ?>, '<?= $item['emoji'] ?>')">Add +</button>
                        </div>
                    </div>
                </div>
                <div class="card-glow"></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ABOUT / FEATURE SECTION -->
<section id="about" class="section section-dark">
    <div class="about-bg-text">TAFRAN</div>
    <div class="container">
        <div class="about-grid">
            <div class="about-left reveal">
                <span class="section-eyebrow">Our Story</span>
                <h2 class="section-title white">Mumbai's Favourite <em>Late-Night Bite</em></h2>
                <p class="about-text">Nestled in the heart of Malvani, Malad West — Tafran Fast Food has been serving flavour-packed meals to the people of Mumbai. From Koliwada Chicken Chilly to Schezwan Fried Noodles, every dish carries the bold spirit of the city.</p>
                <p class="about-text">We believe great food shouldn't stop at midnight. That's why we stay open late, so you always have a delicious option when the craving strikes.</p>
                <div class="feature-pills">
                    <div class="feat-pill">🚀 Fast Delivery</div>
                    <div class="feat-pill">🌙 Late Night Open</div>
                    <div class="feat-pill">🛵 Kerbside Pickup</div>
                    <div class="feat-pill">📦 No-Contact Delivery</div>
                </div>
            </div>
            <div class="about-right reveal">
                <div class="about-3d-card" id="about3dCard">
                    <div class="stat-card">
                        <div class="sc-icon">📍</div>
                        <div class="sc-label">Location</div>
                        <div class="sc-val">Malvani, Malad West</div>
                    </div>
                    <div class="stat-card">
                        <div class="sc-icon">⏰</div>
                        <div class="sc-label">Opens At</div>
                        <div class="sc-val">12:00 PM</div>
                    </div>
                    <div class="stat-card">
                        <div class="sc-icon">💰</div>
                        <div class="sc-label">Price Range</div>
                        <div class="sc-val">₹200 – ₹400</div>
                    </div>
                    <div class="stat-card">
                        <div class="sc-icon">📞</div>
                        <div class="sc-label">Contact</div>
                        <div class="sc-val">077388 88393</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- REVIEWS -->
<section id="reviews" class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-eyebrow">What People Say</span>
            <h2 class="section-title">Customer <em>Reviews</em></h2>
        </div>
        <div class="reviews-grid">
            <?php foreach ($reviews as $r): ?>
            <div class="review-card reveal">
                <div class="review-stars">
                    <?= str_repeat('⭐', $r['stars']) ?>
                </div>
                <p class="review-text">"<?= $r['text'] ?>"</p>
                <div class="review-footer">
                    <div class="reviewer-avatar"><?= substr($r['name'], 0, 1) ?></div>
                    <div>
                        <div class="reviewer-name"><?= $r['name'] ?></div>
                        <div class="review-time"><?= $r['time'] ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section id="contact" class="section section-dark">
    <div class="container">
        <div class="section-header">
            <span class="section-eyebrow">Find Us</span>
            <h2 class="section-title white">Get In <em>Touch</em></h2>
        </div>
        <div class="contact-grid">
            <div class="contact-info reveal">
                <div class="contact-item">
                    <div class="ci-icon">📍</div>
                    <div>
                        <div class="ci-label">Address</div>
                        <div class="ci-val"><?= $restaurant['address'] ?></div>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="ci-icon">📞</div>
                    <div>
                        <div class="ci-label">Phone</div>
                        <div class="ci-val"><a href="tel:<?= $restaurant['phone'] ?>"><?= $restaurant['phone'] ?></a></div>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="ci-icon">⏰</div>
                    <div>
                        <div class="ci-label">Hours</div>
                        <div class="ci-val"><?= $restaurant['hours'] ?></div>
                    </div>
                </div>
                <a href="tel:<?= $restaurant['phone'] ?>" class="btn-primary full-width">📞 Call Now to Order</a>
            </div>
            <div class="contact-map reveal">
                <div class="map-placeholder">
                    <div class="map-pin">📍</div>
                    <p>Gate No 8, Shop 667<br>Malvani Road, Malad West<br>Mumbai – 400095</p>
                    <a href="https://maps.google.com/?q=Tafran+Fast+Food+Malvani+Mumbai" target="_blank" class="btn-ghost small">Open in Maps →</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="container">
        <div class="footer-brand">
            <span class="logo-t">T</span>AFRAN
            <span class="footer-deva">तफरान फास्ट फूड</span>
        </div>
        <p class="footer-copy">© <?= date('Y') ?> Tafran Fast Food · Malvani, Mumbai · All rights reserved</p>
        <p class="footer-love">Made with ❤️ for the people of Mumbai</p>
    </div>
</footer>

<!-- CART TOAST -->
<div id="cartToast" class="cart-toast">
    <span id="toastMsg">Added to cart!</span>
</div>

<!-- FLOATING CART -->
<div id="floatCart" class="float-cart" onclick="toggleCart()">
    🛒 <span id="cartCount">0</span>
</div>

<!-- CART PANEL -->
<div id="cartPanel" class="cart-panel">
    <div class="cart-header">
        <h3>Your Order</h3>
        <button onclick="toggleCart()">✕</button>
    </div>
    <div id="cartItems" class="cart-items"></div>
    <div class="cart-total">
        <span>Total:</span>
        <span id="cartTotal">₹0</span>
    </div>
    <a href="tel:<?= $restaurant['phone'] ?>" class="btn-primary full-width" style="margin-top:1rem">
        📞 Call to Confirm Order
    </a>
</div>

<script src="js/main.js"></script>
</body>
</html>