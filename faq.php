<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - FoodShare</title>
    <link rel="stylesheet" href="style.css">
<<<<<<< HEAD
    <style>
        /* --- Inline FAQ Styling --- */
        .faq-categories {
            text-align: center;
            margin-bottom: 25px;
        }

        .faq-category {
            padding: 10px 20px;
            margin: 5px;
            border: none;
            border-radius: 5px;
            background: #f1f1f1;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        .faq-category.active {
            background: #2e7d32;
            color: white;
        }

        .faq-category-content {
            display: none;
        }

        .faq-category-content.active {
            display: block;
        }

        .faq-item {
            border-bottom: 1px solid #ddd;
            margin: 10px 0;
            padding: 10px 0;
        }

        .faq-question {
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
        }

        .faq-question h3 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }

        .faq-toggle {
            font-size: 22px;
            font-weight: bold;
            color: #2e7d32;
        }

        .faq-answer {
            display: none;
            /* Answer is hidden by default */
            padding: 10px 15px;
            margin-top: 8px;
            background: #f9f9f9;
            border-left: 3px solid #2e7d32;
            border-radius: 6px;
        }

        .faq-item.active .faq-toggle {
            color: #c62828;
        }

        /* --- FIX: Show the answer when the parent item is active --- */
        .faq-item.active .faq-answer {
            display: block;
        }

        .contact-cta {
            background: #f1f8e9;
            text-align: center;
            padding: 40px 0;
            margin-top: 50px;
        }

        .contact-cta h2 {
            color: #2e7d32;
        }

        .contact-cta p {
            color: #1e5b20;
            /* Darker green for contrast. Change this code for a different color! */
            font-size: 1.1em;
            /* Optional: Make the text slightly bigger */
            margin-bottom: 20px;
        }
    </style>
=======
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
</head>

<body>
    <header class="header">
        <div class="container">
            <div class="logo">
                <h1><a href="index.php">🍽️ FoodShare</a></h1>
            </div>
            <nav class="nav">
                <ul class="nav-list">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="blog.php">Blog</a></li>
                    <li><a href="contact.php">Contact</a></li>
<<<<<<< HEAD
                    <li><a href="faq.php" class="active">FAQ</a></li>
                    <li><a href="team.php">Our Team</a></li>
                    <li><a href="privacy.php">Privacy Policy</a></li>
                    <li><a href="terms.php">Terms & Conditions</a></li>
=======
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="logout.php" class="btn btn-secondary">Logout</a></li>
                    <?php else: ?>
                        <li><a href="donor_login.php" class="btn btn-primary">Login</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main class="page-content">
        <section class="page-hero">
            <div class="container">
                <h1>Frequently Asked Questions</h1>
                <p>Find answers to common questions about FoodShare</p>
            </div>
        </section>

        <section class="faq-section">
            <div class="container">
<<<<<<< HEAD

                <!-- Category Buttons -->
                <div class="faq-categories">
                    <button class="faq-category active" onclick="showCategory('general', this)">General</button>
                    <button class="faq-category" onclick="showCategory('donors', this)">For Donors</button>
                    <button class="faq-category" onclick="showCategory('ngos', this)">For NGOs</button>
                    <button class="faq-category" onclick="showCategory('safety', this)">Food Safety</button>
                </div>

                <!-- General Category -->
                <div id="general" class="faq-category-content active">
                    <h2>General Questions</h2>
                    <div class="faq-list">

                        <div class="faq-item">
                            <div class="faq-question">
=======
                <div class="faq-categories">
                    <button class="faq-category active" onclick="showCategory('general')">General</button>
                    <button class="faq-category" onclick="showCategory('donors')">For Donors</button>
                    <button class="faq-category" onclick="showCategory('ngos')">For NGOs</button>
                    <button class="faq-category" onclick="showCategory('safety')">Food Safety</button>
                </div>

                <div id="general" class="faq-category-content active">
                    <h2>General Questions</h2>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
                                <h3>What is FoodShare?</h3>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
<<<<<<< HEAD
                                <p>FoodShare is a platform that connects food donors (households, restaurants, caterers) with NGOs to reduce food waste and fight hunger.</p>
=======
                                <p>FoodShare is a web-based platform that connects food donors (households, restaurants, caterers) with local NGOs to reduce food waste and fight hunger. We make it easy to donate surplus food to those who need it most.</p>
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
                            </div>
                        </div>

                        <div class="faq-item">
<<<<<<< HEAD
                            <div class="faq-question">
=======
                            <div class="faq-question" onclick="toggleFaq(this)">
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
                                <h3>Is FoodShare free to use?</h3>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
<<<<<<< HEAD
                                <p>Yes! FoodShare is completely free for both donors and NGOs.</p>
=======
                                <p>Yes! FoodShare is completely free for both donors and NGOs. Our mission is to reduce food waste and fight hunger, not to make profit.</p>
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
                            </div>
                        </div>

                        <div class="faq-item">
<<<<<<< HEAD
                            <div class="faq-question">
=======
                            <div class="faq-question" onclick="toggleFaq(this)">
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
                                <h3>How does FoodShare work?</h3>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
<<<<<<< HEAD
                                <p>Donors list surplus food, NGOs browse available donations, and both parties coordinate pickups directly through the platform.</p>
=======
                                <p>Donors register and list their surplus food with details like type, quantity, and pickup location. NGOs browse available donations and accept those that match their needs. The platform facilitates the connection and pickup coordination.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                <h3>Who can use FoodShare?</h3>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                <p>Anyone can become a donor - individuals, households, restaurants, caterers, grocery stores, or any organization with surplus food. NGOs must register and be approved by our admin team to ensure they're legitimate organizations.</p>
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
                            </div>
                        </div>
                    </div>
                </div>

<<<<<<< HEAD
                <!-- Donors Category -->
                <div id="donors" class="faq-category-content">
                    <h2>For Donors</h2>
                    <div class="faq-list">

                        <div class="faq-item">
                            <div class="faq-question">
=======
                <div id="donors" class="faq-category-content">
                    <h2>For Donors</h2>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
                                <h3>How do I donate food?</h3>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
<<<<<<< HEAD
                                <p>Register as a donor, log in, and fill out the “Donate Food” form with type, quantity, and pickup details.</p>
=======
                                <p>Register as a donor, log in to your dashboard, and click "Donate Food". Fill out the form with details about your food including type, quantity, expiry date, and pickup location. NGOs will then be able to see and accept your donation.</p>
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
                            </div>
                        </div>

                        <div class="faq-item">
<<<<<<< HEAD
                            <div class="faq-question">
=======
                            <div class="faq-question" onclick="toggleFaq(this)">
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
                                <h3>What types of food can I donate?</h3>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
<<<<<<< HEAD
                                <p>You can donate cooked meals, raw food, packaged food, fruits, and vegetables as long as they are safe for consumption.</p>
=======
                                <p>You can donate cooked food, raw ingredients, packaged food, fruits & vegetables, dairy products, and bakery items. The food should be safe for consumption and within its expiry date.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                <h3>How do I know if my donation was accepted?</h3>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                <p>You'll receive notifications when an NGO accepts your donation. You can also check the status in your donor dashboard under "My Donations".</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                <h3>Can I cancel a donation?</h3>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                <p>You can cancel a donation if it hasn't been accepted yet. Once an NGO accepts your donation, please contact them directly to discuss any changes.</p>
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
                            </div>
                        </div>
                    </div>
                </div>

<<<<<<< HEAD
                <!-- NGOs Category -->
                <div id="ngos" class="faq-category-content">
                    <h2>For NGOs</h2>
                    <div class="faq-list">

                        <div class="faq-item">
                            <div class="faq-question">
=======
                <div id="ngos" class="faq-category-content">
                    <h2>For NGOs</h2>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
                                <h3>How do I register as an NGO?</h3>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
<<<<<<< HEAD
                                <p>Click “Join as NGO”, fill out your organization details, and wait for admin approval (usually within 2–5 days).</p>
=======
                                <p>Click "Join as NGO" on our homepage, fill out the registration form with your organization details and registration number. Your application will be reviewed by our admin team and you'll be notified once approved.</p>
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
                            </div>
                        </div>

                        <div class="faq-item">
<<<<<<< HEAD
                            <div class="faq-question">
=======
                            <div class="faq-question" onclick="toggleFaq(this)">
                                <h3>How long does NGO approval take?</h3>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                <p>NGO approval typically takes 2-5 business days. We verify your organization's legitimacy and registration details before approval.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
                                <h3>How do I accept donations?</h3>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
<<<<<<< HEAD
                                <p>After approval, log in to your NGO dashboard and click “Accept” on available donations matching your needs.</p>
=======
                                <p>Once approved, log in to your NGO dashboard and browse available donations. Click "Accept" on donations that match your needs and capacity. You'll then coordinate pickup with the donor.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                <h3>What if I receive unsafe food?</h3>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                <p>If you receive food that appears unsafe or doesn't match the description, you can report it through your dashboard. Our admin team will investigate and take appropriate action.</p>
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
                            </div>
                        </div>
                    </div>
                </div>

<<<<<<< HEAD
                <!-- Food Safety Category -->
                <div id="safety" class="faq-category-content">
                    <h2>Food Safety</h2>
                    <div class="faq-list">

                        <div class="faq-item">
                            <div class="faq-question">
=======
                <div id="safety" class="faq-category-content">
                    <h2>Food Safety</h2>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
                                <h3>How do you ensure food safety?</h3>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
<<<<<<< HEAD
                                <p>All food must be within expiry date, stored safely, and packed properly before being shared with NGOs.</p>
=======
                                <p>We have strict guidelines for food donations including expiry date requirements, proper storage instructions, and food handling protocols. NGOs can report any safety concerns, and we take immediate action when needed.</p>
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
                            </div>
                        </div>

                        <div class="faq-item">
<<<<<<< HEAD
                            <div class="faq-question">
=======
                            <div class="faq-question" onclick="toggleFaq(this)">
                                <h3>What are the food safety guidelines?</h3>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                <p>Food must be within expiry date, properly stored, and safe for consumption. Cooked food should be donated within 2 hours of cooking or properly refrigerated. All food should be in clean, sealed containers.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
                                <h3>Can I donate expired food?</h3>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
<<<<<<< HEAD
                                <p>No. We do not accept expired or unsafe food donations. FoodShare ensures strict safety standards are followed.</p>
=======
                                <p>No, we do not accept expired food donations. All food must be within its expiry date and safe for consumption to ensure the health and safety of recipients.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                <h3>Who is responsible for food safety?</h3>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                <p>Donors are responsible for ensuring the food they donate is safe and properly described. NGOs should inspect food upon pickup and report any concerns. FoodShare provides guidelines but users are responsible for following food safety protocols.</p>
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
                            </div>
                        </div>
                    </div>
                </div>
<<<<<<< HEAD

            </div>
        </section>

        <!-- Contact CTA -->
=======
            </div>
        </section>

>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
        <section class="contact-cta">
            <div class="container">
                <div class="cta-content">
                    <h2>Still have questions?</h2>
<<<<<<< HEAD
                    <p>Can’t find the answer you’re looking for? Our support team is here to help.</p>
=======
                    <p>Can't find the answer you're looking for? Our support team is here to help.</p>
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
                    <a href="contact.php" class="btn btn-primary">Contact Support</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
<<<<<<< HEAD
=======
            <div class="footer-content">
                <div class="footer-section">
                    <h3>🍽️ FoodShare</h3>
                    <p>Making food donation simple and impactful</p>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="about.php">About</a></li>
                        <li><a href="blog.php">Blog</a></li>
                        <li><a href="faq.php">FAQ</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Legal</h4>
                    <ul>
                        <li><a href="terms.php">Terms & Conditions</a></li>
                        <li><a href="privacy.php">Privacy Policy</a></li>
                        <li><a href="team.php">Our Team</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact</h4>
                    <p>Email: info@foodshare.com</p>
                    <p>Phone: +91 73568 93655</p>
                </div>
            </div>
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
            <div class="footer-bottom">
                <p>&copy; 2025 FoodShare. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="main.js"></script>
    <script src="faq.js"></script>
</body>

</html>