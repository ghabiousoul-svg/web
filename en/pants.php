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

                    <li>
                        <a href="">
                            Jacket <i class="fas fa-caret-down"></i> </a>
                        <ul class="menu-1">
                            <li><a href="north face.php"><span>
                                        north face</span></a>
                            </li>
                            <li><a href="nike.php"> nike</a></li>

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
            <img src="./product/pants/104e6068-b545-4bef-8392-eb9312415222.webp" alt="pants-women"
                style="width:100% ;height: 100%;">
            <div class=" content ">
                <h3 class="atera">
                    You<span> welcome</span></h3>
                <p>To Virtual store<br> 7/7 Day</p><br>
                <a href="">shop now</a>
            </div>
            <div class="media-icons">
                <a href=""><i class="fab fa-facebook-f"></i></a>
                <a href=""><i class="fab fa-instagram"></i></a>
                <a href=""><i class="fab fa-twitter"></i></a>
            </div>
        </div>
        <div class="myslide fade">
            <img src="./product/pants/s-l1200.webp" alt="pants-women" style="width:100% ;height: 100%;">
            <div class=" content ">
                <h3 class="atera">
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
            <h3 class="hading-primary">Pants</h3>
            <p class="text1">Elevate your everyday style with our collection of pants, designed to effortlessly blend
                comfort and fashion!
            </p>
        </div>
        <div class="product-types">
            <figure class="img-item-types ">
                <a href=""><img src="./product/pants/545b071283f6dbfd13a55368684b6d0e.jpg"
                        alt="2 Piece Set Harajuku Fashion Streetweart"></a>
                <p class="descrption-sale"> men pants</p>
                <p class="sale-types"> <a href="">shop now</a></p>
            </figure>
            <figure class="img-item-types">
                <a href=""> <img src="./product/pants/3d1496e0f5ea92e4ba0dd7cdfae745d1.jpg"
                        alt="2 Piece Set Harajuku Fashion Streetweart"></a>
                <p class="descrption-sale">Corduroy Pant</p>
                <p class="sale-types"> <a href="">shop now</a></p>

            </figure>
            <figure class="img-item-types">
                <a href=""><img src="./product/pants/d08e3050544e0fd46fa0a76907ea89e5.jpg" alt="t-shirt"></a>
                <p class="descrption-sale">Men Letter Patched</p>
                <p class="sale-types"><a href="">shop now</a></p>

            </figure>
            <figure class="img-item-types">
                <a href=""><img src="./product/pants/b347226b26108eb06dfb2f8effc9a341.jpg" alt="t-shirt youniverse"></a>
                <p class="descrption-sale">Men Flap Pocket </p>
                <p class="sale-types"><a href="">shop now</a></p>

            </figure>
            <figure class="img-item-types">
                <a href=""><img src="./product/pants/2199962eb3db08e60765f92388d1d5e0.jpg" alt="ls-mahi-warrior"></a>
                <p class="descrption-sale">Men Pocket</p>
                <p class="sale-types"><a href="">shop now</a></p>

            </figure>
        </div>
        <div class="product-types">
            <figure class="img-item-types ">
                <a href=""><img src="./product/pants/694e7c063e115f4dd53e5bce2b94e2be.jpg"
                        alt="2 Piece Set Harajuku Fashion Streetweart"></a>
                <p class="descrption-sale">women pants </p>
                <p class="sale-types"> <a href="">shop now</a></p>
            </figure>
            <figure class="img-item-types">
                <a href=""> <img src="./product/pants/9b3eed9ee5d3abff466da5524fa1c560.jpg"
                        alt="2 Piece Set Harajuku Fashion Streetweart"></a>
                <p class="descrption-sale">sport pants </p>
                <p class="sale-types"> <a href="">shop now</a></p>

            </figure>
            <figure class="img-item-types">
                <a href=""><img src="./product/pants/291100ab068d8361b64e7d4d793d0275.jpg" alt="t-shirt"></a>
                <p class="descrption-sale">Fashion pants</p>
                <p class="sale-types"><a href="">shop now</a></p>

            </figure>
            <figure class="img-item-types">
                <a href=""><img src="./product/pants/79016c2e6167f9ef302d07a7e0eaf589.jpg" alt="t-shirt youniverse"></a>
                <p class="descrption-sale"> pants-women </p>
                <p class="sale-types"><a href="">shop now</a></p>

            </figure>
            <figure class="img-item-types">
                <a href=""><img src="./product/pants/b00febb26f2520b1c55451e60e5b469e.jpg" alt="ls-mahi-warrior"></a>
                <p class="descrption-sale">pants</p>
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