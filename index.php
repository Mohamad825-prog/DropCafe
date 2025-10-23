<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drop Cafe</title>
    <!-- Linking Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <!-- Linking Swiper CSS  -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header / Navbar -->
    <header>
        <nav class="navbar section-content">
            <a href="#" class="nav-logo">
                <h2 class="logo-text">Drop Cafe</h2>
                <h3 class="logo-text">By Ghassan Naffaa</h3>
            </a>

            <ul class="nav-menu">
                <button id="menu-close-button" class="fas fa-times"></button>

                <li class="nav-item">
                    <a href="#" class="nav-link">Home</a>
                </li>
                <li class="nav-item">
                    <a href="#about" class="nav-link">About</a>
                </li>
                <li class="nav-item">
                    <a href="#menu" class="nav-link">Menu</a>
                </li>
                <li class="nav-item">
                    <a href="#testimonials" class="nav-link">Testimonials</a>
                </li>
                <li class="nav-item">
                    <a href="#gallery" class="nav-link">Gallery</a>
                </li>
                <li class="nav-item">
                    <a href="#contact" class="nav-link">Contact</a>
                </li>
                <li class="nav-item">
                    <a href="login.php" class="nav-link">Login</a>
                </li>
            </ul>

            <button id="menu-open-button" class="fas fa-bars"></button>
        </nav>
    </header>

    <main>
        <!-- Hero section -->
        <section class="hero-section">
            <div class="section-content">
                <div class="hero-details">
                    <h2 class="title">Best Coffee</h2>
                    <h3 class="subtitle">Coffee starts with a ... DROP!</h3>
                    <p class="description">Welcome to Our Coffee Shop,
                        When Drop is available it Takes to Turn Your Morning Around!</p>

                    <div class="buttons">
                        <a href="javascript:void(0)" class="button order-now" onclick="showModal()">Order Now</a>
                        <a href="#contact" class="button contact-us">Contact Us</a>
                    </div>
                </div>
                <div class="hero-image-wrapper">
                    <img src="images/photo6.jpg" alt="Hero" class="hero-image">
                </div>
            </div>
        </section>

        <!-- About section -->
        <section class="about-section" id="about">
            <div class="section-content">
                <div class="about-image-wrapper">
                    <img src="images/photo12.jpg" alt="About" class="about-image">
                </div>
                <div class="about-details">
                    <h2 class="section-title">About Us</h2>
                    <p class="text">At Coffee Shop in Saida,
                        Drop is the Best Coffee, Cookies, and Good Vibes! The Place is Modern and Decorated with Taste.
                        They have a good Selection of Desserts: Croissants,Cakes,Muffins.</p>
                    <div class="social-link-list">
                        <a href="https://www.facebook.com/DropLb/?locale=ar_AR" target="_blank" class="social-link"><i
                                class="fa-brands fa-facebook"></i></a>
                        <a href="https://www.instagram.com/drop.byghassannaffaa/?hl=en" target="_blank"
                            class="social-link"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Menu section -->
        <section class="menu-section" id="menu">
            <h2 class="section-title">Our Menu</h2>
            <div class="section-content">
                <ul class="menu-list">
                    <li class="menu-item">
                        <img src="images/photo1.png" alt="Hot Beverages" class="menu-image">
                        <div class="menu-details">
                            <h3 class="name">Hot Beverages</h3>
                            <p class="text">Wide Range of Steaming Hot Coffee to Make You Fresh.</p>
                            <h4 class="items">Lebanese Coffe - 2.50$</h4>
                            <h4 class="items">American Coffe - 2.50$</h4>
                            <h4 class="items">Espresso - 3.00$</h4>
                        </div>
                    </li>
                    <li class="menu-item">
                        <img src="images/photo11.jpg" alt="Cold Beverages" class="menu-image">
                        <div class="menu-details">
                            <h3 class="name">Cold Beverages</h3>
                            <p class="text">Creamy and Frothy Cold Coffee to Make You.</p>
                            <h4 class="items">Iced Late - 4.50$</h4>
                            <h4 class="items">Matcha Latte - 3.00$</h4>
                            <h4 class="items">Mocha Latte - 4.00$</h4>
                        </div>
                    </li>
                    <li class="menu-item">
                        <img src="images/photo13.jpg" alt="Dessert" class="menu-image">
                        <div class="menu-details">
                            <h3 class="name">Dessert</h3>
                            <p class="text">Satiate Your Palate and Take You on a Culinary Treat.</p>
                            <h4 class="items">Mango - 3.50$</h4>
                            <h4 class="items">Blueberry - 3.00$</h4>
                            <h4 class="items">Strawberry - 3.50$</h4>
                        </div>
                    </li>
                </ul>

                <div class="modal" id="orderModal">
                    <div class="modal-content">
                        <span class="close-button" onclick="closeModal()">&times;</span>

                        <form action="order_action.php" method="POST" id="orderForm">
                            <h2 class="order-button">Place Your Order</h2>
                            <input type="text" name="name" placeholder="Name" class="form-input" required>
                            <input type="text" name="number" placeholder="Phone Number" class="form-input" required>
                            <input type="text" name="address" placeholder="Address" class="form-input" required>
                            <input type="datetime-local" name="date" placeholder="Date" class="form-input" required>
                            <textarea name="special" placeholder="Special Requests" class="form-input"
                                required></textarea>
                            <button class="submit-button" type="submit">Submit</button>
                        </form>
                    </div>
                </div>

            </div>
        </section>

        <!-- Testimonials section -->
        <section class="testimonials-section" id="testimonials">
            <h2 class="section-title">Testimonials</h2>
            <div class="section-content">
                <div class="slider-container swiper">
                    <div class="slider-wrapper">
                        <ul class="testimonials-list swiper-wrapper">
                            <li class="testimonial swiper-slide">
                                <img src="images/photo17.jpg" alt="User" class="user-image">
                                <h3 class="name">Mairam</h3>
                                <i class="feedback">Usually more crowded in the evenings, a nice coffee shop offering a
                                    wide
                                    variety of best quality coffee, frappés and smoothies with a lovely atmosphere,
                                    usually
                                    it's more calm inside and in the second floor, friendly staff too.</i>
                            </li>
                            <li class="testimonial swiper-slide">
                                <img src="images/photo18.jpg" alt="User" class="user-image">
                                <h3 class="name">Rahaf</h3>
                                <i class="feedback">Drop by Ghassan Naffaa in Saida, offers an exceptional dining
                                    experience that blends culinary delight with a charming outdoor ambiance. Tucked
                                    away in
                                    a cozy spot in this bustling city, the shop invites you to relax and enjoy a truly
                                    delightful meal under the open sky.</i>
                            </li>
                            <li class="testimonial swiper-slide">
                                <img src="images/photo19.jpg" alt="User" class="user-image">
                                <h3 class="name">Sarah</h3>
                                <i class="feedback">Refreshing coffee and smoothies that boost your mood to
                                    its best mode.</i>
                            </li>
                            <li class="testimonial swiper-slide">
                                <img src="images/photo20.jpg" alt="User" class="user-image">
                                <h3 class="name">Alaa</h3>
                                <i class="feedback">Very nice coffee shop to have a drink at. The place is modern and
                                    decorated with taste.The drinks are good.They have a good selection of desserts:
                                    croissants, cakes, muffins, etc.
                                    Positive point: there is a separated enclosed section for people who want to smoke,
                                    so
                                    that their smoke from the sheeshas and cigarettes doesn't bother the restof the
                                    customers.</i>
                            </li>
                        </ul>

                        <div class="swiper-pagination"></div>
                        <div class="swiper-slide-button swiper-button-prev"></div>
                        <div class="swiper-slide-button swiper-button-next"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Gallery section -->
        <section class="gallery-section" id="gallery">
            <h2 class="section-title">Gallery</h2>
            <div class="section-content">
                <ul class="gallery-list">
                    <li class="gallery-item">
                        <img src="images/photo21.jpg" alt="Gallery" class="gallery-image">
                    </li>
                    <li class="gallery-item">
                        <img src="images/photo22.jpg" alt="Gallery" class="gallery-image">
                    </li>
                    <li class="gallery-item">
                        <img src="images/photo23.jpg" alt="Gallery" class="gallery-image">
                    </li>
                    <li class="gallery-item">
                        <img src="images/photo24.jpg" alt="Gallery" class="gallery-image">
                    </li>
                    <li class="gallery-item">
                        <img src="images/photo25.jpg" alt="Gallery" class="gallery-image">
                    </li>
                    <li class="gallery-item">
                        <img src="images/photo26.jpg" alt="Gallery" class="gallery-image">
                    </li>
                </ul>
            </div>
        </section>

        <!-- Contact section -->
        <section class="contact-section" id="contact">
            <h2 class="section-title">Contact Us</h2>
            <div class="section-content">
                <ul class="conatct-info-list">
                    <li class="contact-info">
                        <i class="fa-solid fa-location-crosshairs"></i>
                        <p>Saida, Elia</p>
                    </li>
                    <li class="contact-info">
                        <i class="fa-regular fa-envelope"></i>
                        <p>info@dropCafe.com</p>
                    </li>
                    <li class="contact-info">
                        <i class="fa-solid fa-phone"></i>
                        <p>+961 01 234 567</p>
                    </li>
                    <li class="contact-info">
                        <i class="fa-regular fa-clock"></i>
                        <p>Monday - Friday: 9:00 AM - 11:00 PM</p>
                    </li>
                    <li class="contact-info">
                        <i class="fa-regular fa-clock"></i>
                        <p>Saturday: Closed</p>
                    </li>
                    <li class="contact-info">
                        <i class="fa-regular fa-clock"></i>
                        <p>Sunday: 10:00 AM - 12:00 AM</p>
                    </li>
                </ul>

                <form action="contact_action.php" class="contact-form" method="POST">
                    <input type="text" name="text" placeholder="Your Name" class="form-input" required>
                    <input type="email" name="email" placeholder="Your Email" class="form-input" required>
                    <textarea name="message" placeholder="Your Message" class="form-input" required></textarea>
                    <button class="submit-button">Submit</button>
                </form>
            </div>
        </section>

        <!-- Footer section -->
        <footer class="footer-section">
            <div class="section-content">
                <p class="copyright-text">@ 2025 Coffee Shop</p>

                <div class="social-link-list">
                    <a href="https://www.facebook.com/DropLb/?locale=ar_AR" target="_blank" class="social-link"><i
                            class="fa-brands fa-facebook"></i></a>
                    <a href="https://www.instagram.com/drop.byghassannaffaa/?hl=en" target="_blank"
                        class="social-link"><i class="fa-brands fa-instagram"></i></a>
                </div>

                <p class="policy-text">
                    <a href="#" class="policy-link">Privacy Policy</a>
                    <span class="separator"></span>
                    <a href="#" class="policy-link">Refund Policy</a>
                </p>
            </div>
        </footer>
    </main>

    <!-- Linking Swiper script -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Linking Custom script -->
    <script src="script.js"></script>

</body>

</html>