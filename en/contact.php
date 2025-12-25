<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Virtual store-contact</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;900&display=swap" rel="stylesheet" />

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/fontawesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="./New folder (2)/style.css">
</head>

<body>
    <header>
        <a href="index1.php" class="barnd">
            <h3 class="logo">Virtual <span class="store">store</span></h3>
        </a>
        <ul class="navigation-items">
            <li> <a href="index1.php"><b>home</b></a></li>
            <li><a href="#"><b>product-types &#x25BE</b></a>
                <ul class="dropdown">
                    <li><a href="T-Shirt.php">T-Shirt</a></li>
                    <li><a href="pants.php"> pants</a></li>
                    <li>
                        <a href="">
                            Jacket <i class="fas fa-caret-down"></i> </a>
                        <ul class="menu-1">
                            <li><a href="north face.php"><span>
                                        north face</span></a>
                            </li>
                            <li>
                                <a href="nike.php"><span>nike</span></a>
                            </li>
                            <li><a href="addias.php"><span>
                                        addidas </span></a>
                            </li>
                        </ul>


                    </li>
                    <li>
                        <a href="">
                            shoes <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                        <ul class="menu">
                            <li><a href="shoes-nike.php"> nike</a></li>
                            <li><a href="shoes-adidas.php">addidas</a>
                            </li>
                            <li><a href="shoes-new blance.php">new balance</a></li>

                        </ul>
                    </li>
                </ul>
            </li>
            <li><a href="#"><b>offers&#x25BE</b> </a>
                <ul class="dropdown">
                    <li><a href="balck friday.php">black Friday</a>
                    </li>
                    <li><a href="new-years.php"> new years</a></li>

                </ul>
            </li>
            <li><a href="about.php"><b>about</b></a></li>
            <li><a href="#"><b>contcat</b></a></li>
        </ul>
        <div class="ionicons-items">
            <a href="login.php"><img class="ionicons" src="../web/New folder/icons/user_2321232.png" alt="login"></a>
            <a href=""><img class="ionicons" src="../web/New folder/icons/shopping-cart.png" alt="shopping"></a>
        </div>
        <ul class="navigation-item">
            <li><img src="./New folder/lan/eng.jpg"><a href="#"><b> English &#x25BE</b></a>
                <ul class="dropdown">
                    <li class="ifrancais"><img src="./New folder/lan/fr.png"><a href="../fr/index1.html">Francais</a>
                    </li>
                </ul>
    </header>
    <div class="slider">
        <div class="myslide fade" style="display: block">
            <img src="./New folder/TELEMMGLPICT000313960470_trans_NvBQzQNjv4Bq7Cadr0IoOOfMS5GpRLWfGbVvz_IXZinEqtDTKahtjvc.webp" alt="TELEMMGLPICT000313960470" style="width: 100%; height: 100%" />
            <div class="content-conctet">
                <h3>Reach out with <span>us now </span></h3>
                <p>
                    Call now for the most beautiful <br />ruins in the fashionable world
                </p>
                <br />
                <a href="">shop now</a>
            </div>
            <div class="media-icons">
                <a href=""><i class="fab fa-facebook-f"></i></a>
                <a href=""><i class="fab fa-instagram"></i></a>
                <a href=""><i class="fab fa-twitter"></i></a>
            </div>
        </div>

        <div class="myslide fade">
            <img src="./New folder/Pitti-Uomo-97-Jan-20-day-1-by-STYLEDUMONDE-Street-Style-Fashion-Photography20200107_48A3264.webp" alt="Style-Fashion" style="width: 100%; height: 100%" />
            <div class="content-conctet">
                <h3 class="atera">We are at your<span> service</span></h3>
                <p>
                    Complete the days of the week <br />
                    At your service 24 hours to 24 hours
                </p>
                <br />
                <a href="">shop now</a>
            </div>
            <div class="media-icons">
                <a href=""><i class="fab fa-facebook-f"></i></a>
                <a href=""><i class="fab fa-instagram"></i></a>
                <a href=""><i class="fab fa-twitter"></i></a>
            </div>
        </div>

        <div class="box active">
            <span class="dot" onclick="currentSlide(1)"></span>
            <span class="dot" onclick="currentSlide(2)"></span>
        </div>
    </div>

    <section class="contcat-section">
        <div class="hero-text-box">
            <p class="text"></p>
            <h3 class="hading-primary">Get In Touch</h3>
            <p class="text1">Contact Us For Any Question</p>
        </div>
        <div class="contact">
            <div class="map-contact">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d25930.09283907325!2d10.060153085825823!3d35.670559995766745!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x12fdcff8cb469907%3A0xad83768cd3d2917!2sEnnaser%2C%20Kairouan!5e0!3m2!1sfr!2stn!4v1712076449643!5m2!1sfr!2stn" width="600" height="450" style="border: 0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="from-contact">
                <h3>send us a Message</h3>
                <from>
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Your name" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="name" placeholder="Your email" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Subject" required>
                    </div>
                    <div class="form-group">
                        <textarea name="Message" placeholder="Your Message"></textarea>
                    </div>
                    <button type="submit">Send Message</button>
            </div>
            </from>
        </div>
        <div class="contact-inforamtion">
            <p><i class="fas fa-phone"></i> +216 28 388 259</p>
            <p><i class="fas fa-envelope"></i>info@example.com</p>
            <p><i class="fas fa-map-marker-alt"></i>city Route Hafouz, Kairouan</p>
        </div>
        </div>

    </section>
    <footer class="footer-container">
        <div class="contatiner ">
            <div class="footer-logo-container">
                <a href="" class="barnd">
                    <h3 class="logo">Virtual store</h3>
                </a>
                <div class="social-linkes">
                    <a href=""><i class="fab fa-facebook-f"></i></a>
                    <a href=""><i class="fab fa-instagram"></i></a>
                    <a href=""><i class="fab fa-twitter"></i></a>
                </div>
                <p class="footer-copyright"> loren ipsum dolor sit amet, consecteteur adipiscing elit. </p>
            </div>
            <div class="footer-account-container">
                <p class="footer-title">Useful Links</p>
                <div class="footer-links">
                    <a href="#">home</a>
                    <a href="#">product-types</a>
                    <a href="#">offers</a>
                    <a href="#">about</a>
                    <a href="#">contcat</a>
                </div>
            </div>
            <div class="footer-account-container">
                <p class="footer-title">Support</p>
                <div class="footer-links">
                    <a href="#">Privacy policy</a>
                    <a href="#">Terms & Conditions</a>
                    <a href="#">About Us</a>
                    <a href="#">Contact</a>
                </div>
            </div>
            <div class="footer-account-container-1">
                <p class="footer-title">Payment Methods</p>
                <div class="footer-links-Payment">
                    <img src="./New folder/Old_Visa_Logo.svg.png">
                    <img src="./New folder/images2.png">
                    <img src="./New folder/download.png">
                </div>
                <p class="footer-copyright"> All major debit/credit cards & paypal </p>
            </div>
        </div>
    </footer>


    <script src="./New folder (2)/main.js"></script>
</body>

</html>