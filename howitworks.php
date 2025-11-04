<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodShare - Local Food Donation System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header class="header">
        <div class="container">
            <div class="logo">
                <h1>🍽️ FoodShare</h1>
            </div>
            <nav class="nav">
                <ul class="nav-list">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="blog.php">Blog</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="faq.php">FAQ</a></li>
                    <li><a href="team.php">Our Team</a></li>
                    <li><a href="privacy.php">Privacy Policy</a></li>
                    <li><a href="terms.php">Terms & Conditions</a></li>
                </ul>
            </nav>
            <div class="mobile-menu-toggle" id="mobile-menu-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </header>

    <main>
        <section class="page-banner">
            <div class="container">
                <h2>How FoodShare Works</h2>
                <p>A simple process to connect food donors with organizations in need</p>
            </div>
        </section>

        <section class="process-flow">
            <div class="container">
                <h2 class="section-title">The FoodShare Process</h2>

                <div class="process-steps">
                    <div class="process-step">
                        <div class="step-number">1</div>
                        <div class="step-content">
                            <h3>Create an Account</h3>
                            <p>Sign up as either a food donor or a distribution organization. Donors can be restaurants,
                                grocery stores, events, or individuals. Organizations can be food banks, shelters,
                                community kitchens, or other non-profits.</p>
                        </div>
                    </div>

                    <div class="process-step">
                        <div class="step-number">2</div>
                        <div class="step-content">
                            <h3>Complete Your Profile</h3>
                            <p>Add your contact information, location, and preferences. Organizations will specify their
                                service radius, food handling capabilities, and typical needs.</p>
                        </div>
                    </div>

                    <div class="process-step">
                        <div class="step-number">3</div>
                        <div class="step-content">
                            <h3>List Available Donations</h3>
                            <p>Donors can easily create listings for available food, including important details like
                                food type, quantity, packaging date, expiry date, and pickup window.</p>
                        </div>
                    </div>

                    <div class="process-step">
                        <div class="step-number">4</div>
                        <div class="step-content">
                            <h3>Find Matching Organizations</h3>
                            <p>Our system automatically notifies nearby organizations about available donations that
                                match their needs and service radius.</p>
                        </div>
                    </div>

                    <div class="process-step">
                        <div class="step-number">5</div>
                        <div class="step-content">
                            <h3>Coordinate Pickup</h3>
                            <p>Organizations can accept donations and coordinate pickup through our built-in messaging
                                system. Both parties will receive reminders and notifications.</p>
                        </div>
                    </div>

                    <div class="process-step">
                        <div class="step-number">6</div>
                        <div class="step-content">
                            <h3>Complete the Donation</h3>
                            <p>After pickup, both parties can provide feedback and ratings. This helps build trust in
                                our community and improves future matches.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="user-types">
            <div class="container">
                <h2 class="section-title">Who Can Use FoodShare?</h2>

                <div class="user-types-grid">
                    <div class="user-type-card">
                        <div class="user-type-icon">🍽️</div>
                        <h3>Restaurants</h3>
                        <p>Reduce waste and help the community by donating excess prepared food or ingredients that
                            would otherwise go to waste.</p>
                    </div>

                    <div class="user-type-card">
                        <div class="user-type-icon">🏪</div>
                        <h3>Grocery Stores</h3>
                        <p>Donate food that's still good to eat but can't be sold due to overstocking, approaching
                            best-before dates, or packaging issues.</p>
                    </div>

                    <div class="user-type-card">
                        <div class="user-type-icon">🎉</div>
                        <h3>Event Organizers</h3>
                        <p>Put excess food from events to good use by connecting with local organizations in need.</p>
                    </div>

                    <div class="user-type-card">
                        <div class="user-type-icon">👨‍👩‍👧‍👦</div>
                        <h3>Individuals</h3>
                        <p>Donate unopened non-perishable items or homegrown produce to help feed those in your
                            community.</p>
                    </div>

                    <div class="user-type-card">
                        <div class="user-type-icon">🏦</div>
                        <h3>Food Banks</h3>
                        <p>Access a wider range of food donations to serve more people in your community.</p>
                    </div>

                    <div class="user-type-card">
                        <div class="user-type-icon">🏠</div>
                        <h3>Shelters</h3>
                        <p>Find regular sources of food to help feed residents while reducing food costs.</p>
                    </div>

                    <div class="user-type-card">
                        <div class="user-type-icon">🥘</div>
                        <h3>Community Kitchens</h3>
                        <p>Access diverse ingredients to create nutritious meals for community members.</p>
                    </div>

                    <div class="user-type-card">
                        <div class="user-type-icon">🌱</div>
                        <h3>Non-Profits</h3>
                        <p>Connect with food donors to support your mission of helping those in need.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="food-guidelines">
            <div class="container">
                <h2 class="section-title">Food Safety Guidelines</h2>

                <div class="guidelines-content">
                    <p class="guidelines-intro">At FoodShare, food safety is our top priority. All donors and
                        organizations must follow these basic guidelines:</p>

                    <div class="guidelines-grid">
                        <div class="guideline-item">
                            <div class="guideline-icon">⏰</div>
                            <div class="guideline-content">
                                <h3>Timing Matters</h3>
                                <p>Food must be within its safe consumption period. All donations must include packaging
                                    and expiry dates.</p>
                            </div>
                        </div>

                        <div class="guideline-item">
                            <div class="guideline-icon">🧊</div>
                            <div class="guideline-content">
                                <h3>Proper Storage</h3>
                                <p>Food must be stored at appropriate temperatures before and during donation.</p>
                            </div>
                        </div>

                        <div class="guideline-item">
                            <div class="guideline-icon">📦</div>
                            <div class="guideline-content">
                                <h3>Packaging Integrity</h3>
                                <p>Food must be in sealed, undamaged packaging. Prepared foods must be in food-safe
                                    containers.</p>
                            </div>
                        </div>

                        <div class="guideline-item">
                            <div class="guideline-icon">🔍</div>
                            <div class="guideline-content">
                                <h3>Accurate Information</h3>
                                <p>All donation listings must include accurate information about food type, allergens,
                                    and handling requirements.</p>
                            </div>
                        </div>
                    </div>

                    <div class="guidelines-note">
                        <p>For more detailed guidelines, please visit our <a href="food-safety.html">Food Safety
                                Guidelines</a> page.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="faq">
            <div class="container">
                <h2 class="section-title">Frequently Asked Questions</h2>

                <div class="faq-list">
                    <div class="faq-item">
                        <div class="faq-question">Is there a cost to use FoodShare?</div>
                        <div class="faq-answer">
                            <p>No, FoodShare is completely free for both donors and recipient organizations. Our mission
                                is to reduce food waste and help feed those in need in our community.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">What types of food can be donated?</div>
                        <div class="faq-answer">
                            <p>Most types of food can be donated, including prepared meals, fresh produce, baked goods,
                                canned and packaged foods, dairy products, and more. All food must meet our safety
                                guidelines and be suitable for consumption.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">How is food safety ensured?</div>
                        <div class="faq-answer">
                            <p>All users must follow our food safety guidelines. Donors must provide accurate
                                information about the food, including packaging date, storage conditions, and allergens.
                                Organizations must have appropriate food handling capabilities. Users can rate each
                                other, helping maintain high standards.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">Who handles transportation of donations?</div>
                        <div class="faq-answer">
                            <p>Typically, recipient organizations are responsible for picking up donations from the
                                donor's location. However, in some cases, donors may offer delivery if specified in the
                                donation listing.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">Can I make recurring donations?</div>
                        <div class="faq-answer">
                            <p>Yes! Many donors set up recurring donations for regular surplus food. You can establish
                                relationships with specific organizations for regular pickups through our messaging
                                system.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">What if no one claims my donation?</div>
                        <div class="faq-answer">
                            <p>While most donations find matches quickly, if your donation hasn't been claimed as the
                                pickup window approaches, our system will send additional notifications to more
                                organizations or suggest extending the pickup window if possible.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="cta-section">
            <div class="container">
                <h2>Ready to Make a Difference?</h2>
                <p>Join our community today and help us fight hunger while reducing food waste.</p>
                <div class="cta-buttons">
                    <a href="register.html" class="btn btn-primary">Get Started</a>
                    <a href="contact.html" class="btn btn-outline">Contact Us</a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <h2>FoodShare</h2>
                    <p>Connecting communities through food sharing</p>
                </div>
                <div class="footer-links">
                    <div class="link-group">
                        <h3>Navigation</h3>
                        <ul>
                            <li><a href="index.html">Home</a></li>
                            <li><a href="how-it-works.html">How It Works</a></li>
                            <li><a href="impact.html">Impact</a></li>
                            <li><a href="about.html">About Us</a></li>
                            <li><a href="contact.html">Contact</a></li>
                        </ul>
                    </div>
                    <div class="link-group">
                        <h3>Get Started</h3>
                        <ul>
                            <li><a href="register.html">Register</a></li>
                            <li><a href="login.html">Login</a></li>
                            <li><a href="donor-dashboard.html">Donor Dashboard</a></li>
                            <li><a href="ngo-dashboard.html">NGO Dashboard</a></li>
                        </ul>
                    </div>
                    <div class="link-group">
                        <h3>Legal</h3>
                        <ul>
                            <li><a href="privacy.html">Privacy Policy</a></li>
                            <li><a href="terms.html">Terms of Service</a></li>
                            <li><a href="food-safety.html">Food Safety Guidelines</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 FoodShare. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>

</html>