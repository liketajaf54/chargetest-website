<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Contact Marcus Chen at ChargeTest. Questions about chargers, review requests, or general inquiries welcome.">
    <meta name="keywords" content="contact chargetest, charger questions, review request">
    <meta name="author" content="Marcus Chen">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://chargetest.com/contact.php">
    <title>Contact - ChargeTest</title>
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
                    <li><a href="about.php">About</a></li>
                    <li><a href="contact.php" class="active">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="contact-section">
            <div class="container">
                <div class="contact-grid">
                    <div class="contact-info">
                        <h1>Get In Touch</h1>
                        <p>Have a question about a charger I've reviewed? Wondering if I've tested something specific? Just want to share your own experiences? I'd love to hear from you.</p>
                        
                        <p>I read every message, though it might take me a few days to respond - this is a side project, not my full-time job.</p>

                        <div class="contact-details">
                            <p><strong>Email:</strong> marcus@chargetest.com</p>
                            <p><strong>Response Time:</strong> Usually within 3-5 days</p>
                            <p><strong>Location:</strong> Portland, Oregon, USA</p>
                        </div>

                        <p style="margin-top: 2rem; color: var(--text-muted);"><em>Note: I don't accept free products for review. If you're a manufacturer looking for exposure, I'd need to purchase your product at retail price to maintain review integrity.</em></p>
                    </div>

                    <div class="contact-form">
                        <form id="contactForm" action="#" method="POST">
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="subject">Subject</label>
                                <input type="text" id="subject" name="subject">
                            </div>
                            <div class="form-group">
                                <label for="message">Message</label>
                                <textarea id="message" name="message" required></textarea>
                            </div>
                            <button type="submit" class="submit-btn">Send Message</button>
                        </form>
                    </div>
                </div>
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
    <script>
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your message! I will respond within 3-5 days.');
            this.reset();
        });
    </script>
</body>
</html>
