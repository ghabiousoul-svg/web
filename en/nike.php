<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Virtual store</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.csst" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/fontawesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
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
                            <li><a href="shoes-new blance.php">new
                                    balance</a></li>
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

    <div class=" slider ">
        <div class="myslide fade" style="display: block;">
            <img src="./product/nike/1_7MJoxgoEQBW-IMEMklTdVg.jpg" alt="content_The-North"
                style="width:100% ;height: 100%;">
            <div class=" content ">
                <h3>
                    welcome</h3>
                <p class="nike">With a focus on quality construction our jackets <br> ensure durability and
                    reliability season after season.</p>

            </div>
            <div class="media-icons">
                <a href=""><i class="fab fa-facebook-f"></i></a>
                <a href=""><i class="fab fa-instagram"></i></a>
                <a href=""><i class="fab fa-twitter"></i></a>
            </div>
        </div>
        <div class="myslide fade">
            <img src="./product/nike/Photomanip-Nike-Logo-For-Free.webp" alt="fa1636b4e4b925a57d6681c33b8af0b4"
                style="width:100% ;height: 100%;">
            <div class=" content ">
                <h3 class="north">
                    New<span> seires</span></h3>
                <p class="nike">sesson 2024 </p><br>
                <a href="">shop now</a>
            </div>
            <div class="media-icons">
                <a href=""><i class="fab fa-facebook-f"></i></a>
                <a href=""><i class="fab fa-instagram"></i></a>
                <a href=""><i class="fab fa-twitter"></i></a>
            </div>
        </div>

        <div class="box active">
            <span class="dot " onclick="currentSlide(1)"></span>
            <span class="dot " onclick="currentSlide(2)"></span>

        </div>


    </div>
    <section class="product-section">
        <div class="hero-text-box">
            <p class="text"></p>
            <h3 class="hading-primary">Nike</h3>
            <p class="text1">Experience the perfect fusion of style and performance with Nike jackets.
            </p>
        </div>
        <div class="product-types">
            <figure class="img-item-types ">
                <a href=""><img src="./product/nike/762aa51a_d4b2_4adc_8572_7ec6f2a438e9.webp"
                        alt="2 Piece Set Harajuku Fashion Streetweart"></a>
                <p class="descrption-sale">bombers nike kids</p>
                <p class="sale-types"> <a href="">shop now</a></p>
            </figure>
            <figure class="img-item-types">
                <a href=""> <img src="./product/nike/images.jfif" alt="2 Piece Set Harajuku Fashion Streetweart"></a>
                <p class="descrption-sale">bombers nike</p>
                <p class="sale-types"> <a href="">shop now</a></p>

            </figure>
            <figure class="img-item-types">
                <a href=""><img src="./product/nike/s-l1200.jpg" alt="t-shirt"></a>
                <p class="descrption-sale">bombers nike black</p>
                <p class="sale-types"><a href="">shop now</a></p>

            </figure>
            <figure class="img-item-types">
                <a href=""><img src="./product/nike/nike-upper-track-jacket.jpeg" alt="t-shirt youniverse"></a>
                <p class="descrption-sale">track jacket </p>
                <p class="sale-types"><a href="">shop now</a></p>

            </figure>
            <figure class="img-item-types">
                <a href=""><img src="./product/nike/sportswear-faux-fur-jacket-.jpg" alt="ls-mahi-warrior"></a>
                <p class="descrption-sale">women jacket</p>
                <p class="sale-types"><a href="">shop now</a></p>

            </figure>
        </div>
        <div class="product-types">
            <figure class="img-item-types ">
                <a href=""><img src="./product/nike/c7bb9f63226021.61ca2f4f2c562.jpg"
                        alt="2 Piece Set Harajuku Fashion Streetweart"></a>
                <p class="descrption-sale"> nike sprot</p>
                <p class="sale-types"> <a href="">shop now</a></p>
            </figure>
            <figure class="img-item-types">
                <a href=""> <img src="./product/nike/1aad3517419cc5cedf6b8bec70c2841a.jpg"
                        alt="2 Piece Set Harajuku Fashion Streetweart"></a>
                <p class="descrption-sale">jacket nike sport pro</p>
                <p class="sale-types"> <a href="">shop now</a></p>

            </figure>
            <figure class="img-item-types">
                <a href=""><img src="./product/nike/23600474-1-blackgrey.webp" alt="t-shirt"></a>
                <p class="descrption-sale">Nike - Legacy</p>
                <p class="sale-types"><a href="">shop now</a></p>

            </figure>
            <figure class="img-item-types">
                <a href=""><img src="./product/nike/4094976.jpg" alt="t-shirt youniverse"></a>
                <p class="descrption-sale">Nike Womens Essential </p>
                <p class="sale-types"><a href="">shop now</a></p>

            </figure>
            <figure class="img-item-types">
                <a href=""><img src="./product/nike/$_12.jfif" alt="ls-mahi-warrior"></a>
                <p class="descrption-sale">Nike Sportswear </p>
                <p class="sale-types"><a href="">shop now</a></p>

            </figure>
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