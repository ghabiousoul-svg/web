<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>login</title>
    <link rel="stylesheet" href="./New folder (2)/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.csst" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/fontawesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
            <li><a href="contact.php"><b>contcat</b></a></li>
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
    <section class="home">
        <div class="content-login">
            <h2>Virtual store</h2>
            <p>
                tep into style with our fashion-forward journal, your ultimate guide
                to dressing with confidence and flair. From the latest trends to
                timeless classics, our curated collection of articles offers
                inspiration for every wardrobe. Dive into fashion tips, style guides,
                and exclusive interviews with industry insiders, guiding you towards
                effortless elegance and personal expression. Whether you're seeking
                chic office attire or weekend casuals, our journal is your go-to
                source for sartorial inspiration. Elevate your wardrobe and embrace
                your unique style journey with us
            </p>
            <a href="">shop now</a>
        </div>
        <div class="wrapper-login">
            <h2>Member login</h2>
            <form action="login_process.php" method="POST" >
                <div class="input-box">
                    <span class="icon">
                        <ion-icon name="mail-outline"></ion-icon>
                    </span>
                    <input type="email" name="email"  id="email" required />
                    <label>Enter your email</label>
                </div>
                <div class="input-box">
                    <span class="icon">
                        <ion-icon name="lock-closed-outline"></ion-icon>
                    </span>
                    <input type="password" name="pswd" id="pswd" required />
                    <label>Enter your password</label>
                </div>
                <div class="remember-forgot">
                    <input id="Remember" type="checkbox" /><label class="Remember">Remember me</label>
                    <a href="">forgot password? </a>
                </div>
                <button type="submit" class="btn">
                    Login
                </button>
                <div class="register-link">
                    <p>
                        Not a member?<a href="./register.php">sign up now</a>
                    </p>
                </div>
            </form>
            <div class="Links-icons">
                <a href=""><ion-icon name="logo-facebook"></ion-icon></a>
                <a href=""><ion-icon name="logo-instagram"></ion-icon></a>
                <a href=""><ion-icon name="logo-twitter"></ion-icon></a>
            </div>
        </div>
    </section>
    <footer class="footer-container">
        <div class="contatiner">
            <div class="footer-logo-container">
                <a href="" class="barnd">
                    <h3 class="logo">Virtual store</h3>
                </a>
                <div class="social-linkes">
                    <a href=""><i class="fab fa-facebook-f"></i></a>
                    <a href=""><i class="fab fa-instagram"></i></a>
                    <a href=""><i class="fab fa-twitter"></i></a>
                </div>
                <p class="footer-copyright">
                    loren ipsum dolor sit amet, consecteteur adipiscing elit.
                </p>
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
                    <img src="./New folder/Old_Visa_Logo.svg.png" />
                    <img src="./New folder/images2.png" />
                    <img src="./New folder/download.png" />
                </div>
                <p class="footer-copyright">All major debit/credit cards & paypal</p>
            </div>
        </div>
    </footer>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>

</html>