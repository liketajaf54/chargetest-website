<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="About Marcus Chen, the person behind ChargeTest. Learn why I started testing charging devices and my approach to honest reviews.">
    <meta name="keywords" content="about chargetest, marcus chen, charging device reviewer">
    <meta name="author" content="Marcus Chen">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://chargetest.com/about.php">
    <title>About Me - ChargeTest</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect x='20' y='30' width='60' height='40' rx='5' fill='%23e94560'/><rect x='80' y='40' width='8' height='20' rx='2' fill='%23e94560'/><rect x='30' y='40' width='15' height='20' fill='%231a1a2e'/><rect x='50' y='40' width='15' height='20' fill='%231a1a2e'/></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Crimson+Pro:wght@400;600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="page-loader" id="pageLoader">
        <div class="loader-spinner"></div>
    </div>

    <header class="main-header">
        <div class="header-inner">
            <a href="index.php" class="logo">
                <span class="logo-icon">CT</span>
                <span class="logo-text">ChargeTest</span>
            </a>
            <button class="burger-menu" id="burgerMenu" aria-label="Toggle navigation menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <nav class="main-nav" id="mainNav" role="navigation">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li class="has-dropdown">
                        <a href="#">Reviews</a>
                        <ul class="dropdown">
                            <li><a href="wireless-charging-stand.php">Wireless Stand</a></li>
                            <li><a href="usb-c-power-adapter.php">USB-C Adapter</a></li>
                            <li><a href="car-charger-dual-port.php">Car Charger</a></li>
                        </ul>
                    </li>
                    <li><a href="about.php" class="active">About</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="about-hero">
            <div class="container">
                <div class="about-content">
                    <div class="about-image">
                        <div class="about-image-placeholder">MC</div>
                        <h3>Marcus Chen</h3>
                        <p style="color: var(--text-muted);">Charging Enthusiast & Tester</p>
                    </div>
                    <div class="about-text">
                        <h1>The Story Behind ChargeTest</h1>
                        <p>In 2022, a $15 charging cable from a gas station killed my phone. Not dramatically - it just slowly damaged the battery over a few weeks until the phone would randomly shut down at 40% battery. That $15 "bargain" cost me a $900 phone replacement.</p>

                        <p>That experience made me obsessive about charging equipment. I started researching, testing, and documenting everything. What started as personal notes became a spreadsheet. The spreadsheet became a database. The database became this website.</p>

                        <p>I'm a software developer by trade, living in Portland, Oregon. Testing chargers isn't my job - it's what happens when someone with analytical tendencies gets burned by bad tech. I buy all the products I review with my own money, and I use them for months before writing anything.</p>

                        <p>My approach is simple: I don't care about unboxing experiences or spec sheets. I care about whether something still works six months later, whether it actually charges as fast as claimed, and whether it's worth your money.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="intro-section">
            <div class="container">
                <h2>How I Test</h2>
                <p>Every charger I review goes through the same process:</p>
                <ul style="color: var(--text-secondary); margin: 1.5rem 0; padding-left: 2rem;">
                    <li style="margin-bottom: 0.75rem;"><strong>Initial Testing:</strong> I measure actual power output with a USB power meter, not manufacturer claims.</li>
                    <li style="margin-bottom: 0.75rem;"><strong>Real-World Use:</strong> Minimum 3 months of daily use before I write anything.</li>
                    <li style="margin-bottom: 0.75rem;"><strong>Temperature Testing:</strong> I check heat buildup under load with an infrared thermometer.</li>
                    <li style="margin-bottom: 0.75rem;"><strong>Compatibility:</strong> I test with multiple devices - iPhones, Android phones, tablets, laptops.</li>
                    <li style="margin-bottom: 0.75rem;"><strong>Durability:</strong> I note any degradation over time - loose ports, slower charging, physical wear.</li>
                </ul>
                <p>I don't accept free products from manufacturers. Everything here is purchased at retail price. This keeps my reviews honest and my recommendations trustworthy.</p>
            </div>
        </section>
    </main>

    <footer class="main-footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>ChargeTest</h4>
                <p>Independent charging device reviews based on real-world testing.</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Me</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="privacy-policy.php">Privacy Policy</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Contact</h4>
                <p>Email: marcus@chargetest.com</p>
                <p>Last Updated: February 2025</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>2025 ChargeTest. All rights reserved.</p>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>
