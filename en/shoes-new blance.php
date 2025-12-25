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

                            <li><a href="shoes-adidas.php"><span>
                                        addidas </span></a>
                            </li>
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
            <img src="./product/new/6eb6e496a7c4f186940e862c3deacebd74ab3a89-1100x735.jpg" alt="new balance"
                style="width:100% ;height: 100%;">
            <div class=" content ">
                <h3>
                    New Balance</h3>
                <p>Step into comfort and style <br> with New Balance shoes</p>

            </div>
            <div class="media-icons">
                <a href=""><i class="fab fa-facebook-f"></i></a>
                <a href=""><i class="fab fa-instagram"></i></a>
                <a href=""><i class="fab fa-twitter"></i></a>
            </div>
        </div>
        <div class="myslide fade">
            <img src="./product/new/palace-skateboards-new-balance-991-news.jpg " alt=fa1636b4e4b925a57d6681c33b8af0b4"
                style="width:100% ;height: 100%;">
            <div class=" content ">
                <h3>
                    New<span> seires</span></h3>
                <p>sesson 2024 </p><br>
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
            <h3 class="hading-primary">New Balance</h3>
            <p class="text1">Designed with a focus on both performance and fashion, our footwear collection offers the
                perfect blend of functionality and aestheticse.
            </p>
        </div>
        <div class="product-types">
            <figure class="img-item-types ">
                <a href=""><img src="./product/new/6baa1a165cbe869c4de5408c37f9294fa.jpg"
                        alt="2 Piece Set Harajuku Fashion Streetweart"></a>
                <p class="descrption-sale"> New Balance 550 </p>
                <p class="sale-types"> <a href="">shop now</a></p>
            </figure>
            <figure class="img-item-types">
                <a href=""> <img src="./product/new/2566ba3fa8d486d802c6ce0c0878f02b.jpg"
                        alt="2 Piece Set Harajuku Fashion Streetweart"></a>
                <p class="descrption-sale">New balance 9060</p>
                <p class="sale-types"> <a href="">shop now</a></p>

            </figure>
            <figure class="img-item-types">
                <a href=""><img src="./product/new/6baa1a165cbe869c4de5408c37f9294f.jpg" alt="t-shirt"></a>
                <p class="descrption-sale">new balance 530</p>
                <p class="sale-types"><a href="">shop now</a></p>

            </figure>
            <figure class="img-item-types">
                <a href=""><img src="./product/new/f0fae022a8cbc567b51f469f25c2a91b.jpg" alt="t-shirt youniverse"></a>
                <p class="descrption-sale">new balance women </p>
                <p class="sale-types"><a href="">shop now</a></p>

            </figure>
            <figure class="img-item-types">
                <a href=""><img src="./product/new/NEWBALANCE-X-COURIR-SLIDER-TABLETTE-FR-1200x600px.jpg"
                        alt="ls-mahi-warrior"></a>
                <p class="descrption-sale">New Balance </p>
                <p class="sale-types"><a href="">shop now</a></p>

            </figure>
        </div>
        <div class="product-types">
            <figure class="img-item-types ">
                <a href=""><img src="./product/new/bbe184d42133dcaaa28098450f28b41b.jpg"
                        alt="2 Piece Set Harajuku Fashion Streetweart"></a>
                <p class="descrption-sale"> New Balance 1906d</p>
                <p class="sale-types"> <a href="">shop now</a></p>
            </figure>
            <figure class="img-item-types">
                <a href=""> <img src="./product/new/ee18a6e391abcb2ea2e0e9227a21b670.jpg"
                        alt="2 Piece Set Harajuku Fashion Streetweart"></a>
                <p class="descrption-sale">New Balance Classics 574</p>
                <p class="sale-types"> <a href="">shop now</a></p>

            </figure>
            <figure class="img-item-types">
                <a href=""><img src="./product/new/88868eb1dc09be4b6db1baafaaadc100.jpg" alt="t-shirt"></a>
                <p class="descrption-sale">New Balance 9060</p>
                <p class="sale-types"><a href="">shop now</a></p>

            </figure>
            <figure class="img-item-types">
                <a href=""><img src="./product/new/e0e3a00dfc5520664a65f369a270ca1f.jpg" alt="t-shirt youniverse"></a>
                <p class="descrption-sale">Calzado New Balance </p>
                <p class="sale-types"><a href="">shop now</a></p>

            </figure>
            <figure class="img-item-types">
                <a href=""><img src="./product/new/9393ee9c7633b4a41b0d401228ec8cf5.jpg" alt="ls-mahi-warrior"></a>
                <p class="descrption-sale">New Balance Shoes Outfit </p>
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