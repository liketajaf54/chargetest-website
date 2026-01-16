<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Personal reviews and real-world testing of charging devices. Honest opinions on wireless chargers, USB-C adapters, and car chargers from daily use.">
    <meta name="keywords" content="charger reviews, wireless charging, USB-C charger, car charger, power adapter, charging devices">
    <meta name="author" content="Marcus Chen">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://chargetest.com/">
    <meta property="og:title" content="ChargeTest - Real Charging Device Reviews">
    <meta property="og:description" content="Personal reviews and real-world testing of charging devices.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://chargetest.com/">
    <title>ChargeTest - Real Charging Device Reviews</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect x='20' y='30' width='60' height='40' rx='5' fill='%23e94560'/><rect x='80' y='40' width='8' height='20' rx='2' fill='%23e94560'/><rect x='30' y='40' width='15' height='20' fill='%231a1a2e'/><rect x='50' y='40' width='15' height='20' fill='%231a1a2e'/></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Crimson+Pro:wght@400;600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "ChargeTest",
        "url": "https://chargetest.com/",
        "description": "Personal reviews and real-world testing of charging devices",
        "author": {
            "@type": "Person",
            "name": "Marcus Chen"
        }
    }
    </script>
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
                    <li><a href="index.php" class="active">Home</a></li>
                    <li class="has-dropdown">
                        <a href="#reviews">Reviews</a>
                        <ul class="dropdown">
                            <li><a href="wireless-charging-stand.php">Wireless Stand</a></li>
                            <li><a href="usb-c-power-adapter.php">USB-C Adapter</a></li>
                            <li><a href="car-charger-dual-port.php">Car Charger</a></li>
                        </ul>
                    </li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="hero-content">
                <h1>I Test Chargers So You Don't Have To</h1>
                <p>Three years of daily testing. Dozens of chargers. Real opinions from someone who actually uses them, not just unboxes them for a video.</p>
            </div>
            <div class="hero-visual">
                <div class="hero-card">
                    <span class="stat-number">47</span>
                    <span class="stat-label">Devices Tested</span>
                </div>
                <div class="hero-card">
                    <span class="stat-number">3+</span>
                    <span class="stat-label">Years Experience</span>
                </div>
            </div>
        </section>

        <section class="intro-section">
            <div class="container">
                <h2>Why Another Charger Review Site?</h2>
                <p>Look, I get it. There are thousands of tech review sites out there. But here's the thing - most reviewers test a charger for a week, write up some specs, and move on. I actually live with these things.</p>
                <p>My name's Marcus, and I've been obsessively testing charging equipment since 2022 when a cheap charger literally fried my phone. That $15 "bargain" cost me a $900 phone. Never again.</p>
                <p>Every review here comes from at least 3 months of real use. I test charging speeds, heat buildup, durability, and compatibility with actual devices - not just manufacturer specs. When I say something works well, it's because I've used it daily.</p>
            </div>
        </section>

        <section class="reviews-section" id="reviews">
            <div class="container">
                <h2>Latest Reviews</h2>
                <div class="reviews-grid">
                    <article class="review-card review-card-large">
                        <div class="review-image">
                            <img src="image-proxy.php?id=wireless" alt="Wireless charging stand on desk with smartphone" loading="lazy">
                            <span class="image-credit">Photo: Pixabay</span>
                        </div>
                        <div class="review-content">
                            <span class="review-category">Wireless</span>
                            <h3>The Wireless Stand That Changed My Morning Routine</h3>
                            <p>After testing 12 different wireless chargers, I finally found one that doesn't overheat my phone at 3 AM. Six months in, here's what I've learned.</p>
                            <div class="review-meta">
                                <span>Updated: January 2025</span>
                                <span>8 min read</span>
                            </div>
                            <a href="wireless-charging-stand.php" class="read-more">Read Full Review</a>
                        </div>
                    </article>

                    <article class="review-card">
                        <div class="review-image">
                            <img src="image-proxy.php?id=usbc" alt="USB-C wall charger plugged into outlet" loading="lazy">
                            <span class="image-credit">Photo: Pixabay</span>
                        </div>
                        <div class="review-content">
                            <span class="review-category">Wall Adapter</span>
                            <h3>65W USB-C: Worth It or Overkill?</h3>
                            <p>I tested this charger with my MacBook, iPad, and phone simultaneously. The results surprised me.</p>
                            <div class="review-meta">
                                <span>Updated: February 2025</span>
                            </div>
                            <a href="usb-c-power-adapter.php" class="read-more">Read Review</a>
                        </div>
                    </article>

                    <article class="review-card review-card-offset">
                        <div class="review-image">
                            <img src="image-proxy.php?id=car" alt="Car charger adapter with cable" loading="lazy">
                            <span class="image-credit">Photo: Pixabay</span>
                        </div>
                        <div class="review-content">
                            <span class="review-category">Car</span>
                            <h3>15,000 Miles with This Car Charger</h3>
                            <p>Road trips, daily commutes, extreme temperatures. This charger has seen it all. Here's my verdict after a year.</p>
                            <div class="review-meta">
                                <span>Updated: January 2025</span>
                            </div>
                            <a href="car-charger-dual-port.php" class="read-more">Read Review</a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="cta-section">
            <div class="container">
                <h2>Questions About a Specific Charger?</h2>
                <p>I've tested more than I can fit on this site. Drop me a message and I'll share what I know.</p>
                <a href="contact.php" class="cta-button">Get in Touch</a>
            </div>
        </section>
    </main>

    <footer class="main-footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>ChargeTest</h4>
                <p>Independent charging device reviews based on real-world testing. No sponsored content, no affiliate pressure.</p>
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

    <div class="cookie-banner" id="cookieBanner">
        <div class="cookie-content">
            <h4>Cookie Preferences</h4>
            <p>This site uses cookies to improve your experience. Choose your preference below.</p>
            <div class="cookie-buttons">
                <button class="cookie-btn accept" id="cookieAccept">Accept All</button>
                <button class="cookie-btn reject" id="cookieReject">Reject All</button>
                <button class="cookie-btn settings" id="cookieSettings">Settings</button>
            </div>
            <div class="cookie-settings-panel" id="cookieSettingsPanel">
                <div class="cookie-option">
                    <label><input type="checkbox" checked disabled> Essential (Required)</label>
                </div>
                <div class="cookie-option">
                    <label><input type="checkbox" id="analyticsCookie"> Analytics</label>
                </div>
                <button class="cookie-btn accept" id="cookieSave">Save Settings</button>
            </div>
        </div>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
