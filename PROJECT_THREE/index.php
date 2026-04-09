<?php
session_start();

$status = $_GET['status'] ?? '';
$message = '';

if ($status === 'order-success') {
    $message = 'Order placed successfully.';
} elseif ($status === 'contact-success') {
    $message = 'Message sent successfully.';
} elseif ($status === 'login-required') {
    $message = 'Please log in to continue.';
} elseif ($status === 'logged-out') {
    $message = 'You have been logged out.';
} elseif ($status === 'error') {
    $message = 'Something went wrong. Please try again.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Management Demo</title>
    <style>
        :root {
            --bg: #f5efe4;
            --bg-deep: #e7d3b2;
            --surface: rgba(255, 250, 243, 0.86);
            --surface-strong: #fffdf8;
            --text: #25170f;
            --muted: #705a49;
            --brand: #8b4d2f;
            --brand-strong: #5c2c18;
            --accent: #d7a24f;
            --line: rgba(102, 67, 39, 0.14);
            --shadow: 0 22px 50px rgba(67, 39, 18, 0.14);
            --radius-xl: 28px;
            --radius-lg: 20px;
            --radius-md: 14px;
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(215, 162, 79, 0.32), transparent 34%),
                radial-gradient(circle at right 20%, rgba(139, 77, 47, 0.14), transparent 25%),
                linear-gradient(180deg, #f9f2e7 0%, var(--bg) 54%, #efe2cd 100%);
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.12) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.12) 1px, transparent 1px);
            background-size: 36px 36px;
            mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.35), transparent 75%);
            opacity: 0.3;
        }

        .nav {
            position: sticky;
            top: 0;
            z-index: 10;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
            padding: 18px 24px;
            backdrop-filter: blur(18px);
            background: rgba(38, 22, 12, 0.82);
            border-bottom: 1px solid rgba(255, 236, 211, 0.14);
        }

        .nav a {
            color: #fff8f0;
            text-decoration: none;
            padding: 10px 14px;
            border-radius: 999px;
            transition: background 0.25s ease, transform 0.25s ease;
        }

        .nav a:hover {
            background: rgba(255, 255, 255, 0.12);
            transform: translateY(-1px);
        }

        .admin-link {
            margin-left: auto;
            background: linear-gradient(135deg, var(--accent), #f0c97c);
            color: var(--brand-strong) !important;
            font-weight: 700;
        }

        .notice {
            margin: 22px auto 0;
            max-width: 1120px;
            padding: 14px 18px;
            border-radius: 999px;
            color: #214528;
            background: rgba(233, 247, 236, 0.92);
            border: 1px solid rgba(38, 119, 58, 0.14);
            box-shadow: 0 10px 25px rgba(33, 69, 40, 0.08);
        }

        .hero {
            padding: 72px 20px 36px;
        }

        .container {
            width: min(1120px, calc(100% - 32px));
            margin: 0 auto;
        }

        .hero-panel {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 34px;
            align-items: center;
            padding: 34px;
            border-radius: var(--radius-xl);
            background:
                linear-gradient(135deg, rgba(255, 248, 236, 0.96), rgba(255, 243, 223, 0.82)),
                linear-gradient(135deg, rgba(139, 77, 47, 0.08), transparent);
            border: 1px solid rgba(139, 77, 47, 0.14);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .hero-copy h1 {
            margin: 0 0 12px;
            font-size: clamp(2.5rem, 6vw, 4.8rem);
            line-height: 0.95;
            letter-spacing: -0.04em;
        }

        .hero-copy p {
            max-width: 560px;
            margin: 0 0 18px;
            font-size: 1.08rem;
            line-height: 1.8;
            color: var(--muted);
        }

        .eyebrow {
            display: inline-block;
            margin-bottom: 16px;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 0.78rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            background: rgba(139, 77, 47, 0.08);
            color: var(--brand);
        }

        .hero-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 24px;
        }

        .hero-stats div {
            min-width: 132px;
            padding: 14px 16px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.72);
            border: 1px solid var(--line);
        }

        .hero-stats strong {
            display: block;
            font-size: 1.35rem;
            color: var(--brand-strong);
        }

        .hero-stats span {
            color: var(--muted);
            font-size: 0.95rem;
        }

        .hero-image {
            position: relative;
            min-height: 360px;
        }

        .hero-image::before {
            content: "";
            position: absolute;
            inset: auto auto 18px -14px;
            width: 120px;
            height: 120px;
            border-radius: 28px;
            background: linear-gradient(135deg, rgba(139, 77, 47, 0.95), rgba(215, 162, 79, 0.85));
            z-index: 0;
        }

        .hero-image img {
            position: relative;
            z-index: 1;
            width: 100%;
            height: 100%;
            min-height: 360px;
            object-fit: cover;
            border-radius: 24px;
            box-shadow: 0 24px 50px rgba(68, 39, 19, 0.25);
        }

        .content-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 20px;
            padding-bottom: 40px;
        }

        .section {
            padding: 26px;
            border-radius: var(--radius-lg);
            background: var(--surface);
            border: 1px solid rgba(255, 255, 255, 0.65);
            box-shadow: var(--shadow);
            backdrop-filter: blur(12px);
        }

        .section h2 {
            margin-top: 0;
            margin-bottom: 14px;
            font-size: 1.9rem;
        }

        .section p {
            color: var(--muted);
            line-height: 1.8;
        }

        .about-card { grid-column: span 5; }
        .menu-card { grid-column: span 7; }
        .gallery-card { grid-column: span 12; }
        .order-card, .contact-card { grid-column: span 6; }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        th {
            padding: 0 14px 10px;
            text-align: left;
            color: var(--brand);
            font-size: 0.88rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        td {
            padding: 16px 14px;
            text-align: left;
            background: rgba(255, 255, 255, 0.88);
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
        }

        td:first-child {
            border-left: 1px solid var(--line);
            border-radius: 14px 0 0 14px;
        }

        td:last-child {
            border-right: 1px solid var(--line);
            border-radius: 0 14px 14px 0;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 16px;
        }

        .gallery a {
            display: block;
            overflow: hidden;
            border-radius: 18px;
            position: relative;
            box-shadow: 0 18px 30px rgba(70, 37, 16, 0.16);
        }

        .gallery a::after {
            content: "Book this experience";
            position: absolute;
            left: 14px;
            bottom: 14px;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(24, 16, 11, 0.7);
            color: #fff;
            font-size: 0.78rem;
            letter-spacing: 0.04em;
        }

        .gallery img {
            width: 100%;
            height: 210px;
            object-fit: cover;
            display: block;
            transition: transform 0.4s ease, filter 0.4s ease;
        }

        .gallery a:hover img {
            transform: scale(1.08);
            filter: saturate(1.1);
        }

        form {
            display: grid;
            gap: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 14px 16px;
            border-radius: 14px;
            border: 1px solid rgba(108, 67, 40, 0.16);
            background: rgba(255, 255, 255, 0.92);
            color: var(--text);
            font: inherit;
            outline: none;
            transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.25s ease;
        }

        input:focus, select:focus, textarea:focus {
            border-color: rgba(139, 77, 47, 0.65);
            box-shadow: 0 0 0 4px rgba(215, 162, 79, 0.22);
            transform: translateY(-1px);
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        button {
            padding: 14px 18px;
            border: 0;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--brand), var(--brand-strong));
            color: #fff7ef;
            font: inherit;
            font-weight: 700;
            letter-spacing: 0.04em;
            cursor: pointer;
            box-shadow: 0 14px 28px rgba(92, 44, 24, 0.26);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 34px rgba(92, 44, 24, 0.3);
        }

        @media (max-width: 900px) {
            .hero-panel {
                grid-template-columns: 1fr;
                padding: 24px;
            }

            .about-card,
            .menu-card,
            .gallery-card,
            .order-card,
            .contact-card {
                grid-column: span 12;
            }

            .admin-link {
                margin-left: 0;
            }
        }

        @media (max-width: 640px) {
            .nav {
                padding: 14px;
            }

            .nav a {
                width: 100%;
                text-align: center;
            }

            .hero {
                padding-top: 26px;
            }

            .hero-copy h1 {
                font-size: 2.5rem;
            }

            .section {
                padding: 20px;
            }

            .hero-image img {
                min-height: 280px;
            }
        }
    </style>
</head>
<body>
    <div class="nav">
        <a href="index.php">Home</a>
        <a href="index.php#about">About</a>
        <a href="index.php#menu">Menu</a>
        <a href="index.php#gallery">Gallery</a>
        <a href="index.php#order">Order</a>
        <a href="index.php#contact">Contact</a>
        <a class="admin-link" href="login.php">Admin</a>
    </div>

    <?php if ($message !== ''): ?>
        <div class="notice"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <div class="hero">
        <div class="container">
            <div class="hero-panel">
                <div class="hero-copy">
                    <span class="eyebrow">Luxury Stay and Dining</span>
                    <h1>Welcome to Our Hotel</h1>
                    <p>Enjoy refined comfort, signature meals, and a warm atmosphere designed to turn every visit into a memorable experience.</p>
                    <div class="hero-stats">
                        <div>
                            <strong>5-Star</strong>
                            <span>Guest service</span>
                        </div>
                        <div>
                            <strong>24/7</strong>
                            <span>Reception support</span>
                        </div>
                        <div>
                            <strong>Fresh</strong>
                            <span>Chef-crafted menu</span>
                        </div>
                    </div>
                </div>
                <div class="hero-image">
                    <img src="image/img1.jpg" alt="Hotel food display">
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="content-grid">
        <div class="section about-card" id="about">
            <h2>About Us</h2>
            <p>We provide quality food and comfortable accommodation for our guests.</p>
        </div>

        <div class="section menu-card" id="menu">
            <h2>Menu</h2>
            <table>
                <tr><th>Item</th><th>Price</th></tr>
                <tr><td>Fish</td><td>$10</td></tr>
                <tr><td>Drink</td><td>$5</td></tr>
                <tr><td>Fresh Juice</td><td>$7</td></tr>
            </table>
        </div>

        <div class="section gallery-card" id="gallery">
            <h2>Gallery</h2>
            <div class="gallery">
                <a href="#order"><img src="image/img1.jpg" alt="Gallery image 1"></a>
                <a href="#order"><img src="image/img2.jpg" alt="Gallery image 2"></a>
                <a href="#order"><img src="image/img3.jpg" alt="Gallery image 3"></a>
                <a href="#order"><img src="image/img4.jpg" alt="Gallery image 4"></a>
                <a href="#order"><img src="image/img5.jpg" alt="Gallery image 5"></a>
            </div>
        </div>

        <div class="section order-card" id="order">
            <h2>Order Food</h2>
            <form action="order.php" method="post">
                <input type="text" name="fullname" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="phone" placeholder="Phone" required>
                <select name="menu" required>
                    <option value="Fish">Fish</option>
                    <option value="Drink">Drink</option>
                    <option value="Fresh Juice">Fresh Juice</option>
                </select>
                <textarea name="address" placeholder="Address" required></textarea>
                <input type="date" name="date" required>
                <button type="submit">Order</button>
            </form>
        </div>

        <div class="section contact-card" id="contact">
            <h2>Contact Us</h2>
            <form action="contact.php" method="post">
                <input type="text" name="fullname" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="phone" placeholder="Phone" required>
                <input type="text" name="location" placeholder="Location" required>
                <textarea name="message" placeholder="Your message" required></textarea>
                <button type="submit">Send</button>
            </form>
        </div>
        </div>
    </div>
</body>
</html>
