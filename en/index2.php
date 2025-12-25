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
    <a href="" class="barnd">
            <h3 class="logo">Virtual <span class="store">store</span></h3>
        </a>
        <ul class="navigation-items">
            <li> <a href="#"><b>home</b></a></li>
            <li><a href="#"><b>types-product &#x25BE</b></a>
                <ul class="dropdown">
                    <li><a href="T-Shirt.php">T-Shirt</a></li>
                    <li><a href="pants.php"> pants</a></li>
                    <li>
                        <a href="">
                            jacket <i class="fas fa-caret-down"></i> </a>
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
            <li><a href="#"><b>offres&#x25BE</b> </a>
                <ul class="dropdown">
                    <li><a href="balck friday.php">Black Friday</a>
                    </li>
                    <li><a href="new-years.php"> new years</a></li>

                </ul>
            </li>
            <li><a href="about.php"><b>about</b></a></li>
            <li><a href="contact.php"><b>contcat</b></a></li>
        </ul>
        <div class="ionicons-items">
            <a href="index1.php"><ion-icon name="log-out-outline"></ion-icon></a>
            <a href=""><img class="ionicons" src="../web/New folder/icons/shopping-cart.png" alt="shopping"></a>
        </div>
        <ul class="navigation-item">
            <li><img src="./New folder/lan/eng.jpg"><a href="../en/index1.html"><b> Englais &#x25BE
                            </b></a>
                <ul class="dropdown">
                    <li class="ifrancais"><img src="./New folder/lan/fr.png"><a href="#">Francais </a></li>
                </ul>
            </li>
        </ul>
    </header>

    <div class=" slider ">
        <div class="myslide fade" style="display: block;">
            <img src="./New folder/MG_7218_1.jpg" alt="MG_7218_1" style="width:100% ;height: 100%;">
            <div class=" content ">
                <h3>
                    seasonal<span> offer</span></h3>
                <p>black Friday Special<br> 50% Off.</p><br>
                <a href="./balck friday.html">shop now</a>
            </div>
            <div class="media-icons">
                <a href=""><i class="fab fa-facebook-f"></i></a>
                <a href=""><i class="fab fa-instagram"></i></a>
                <a href=""><i class="fab fa-twitter"></i></a>
            </div>
        </div>
        <div class="myslide fade">
            <img src="./New folder/fa1636b4e4b925a57d6681c33b8af0b4.jpg" alt="fa1636b4e4b925a57d6681c33b8af0b4"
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
        <div class="myslide fade">
            <img src="./New folder/00_social.webp" alt="00_social" style="width:100% ;height: 100%;">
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

        <div class="box active">
            <span class="dot " onclick="currentSlide(1)"></span>
            <span class="dot " onclick="currentSlide(2)"></span>
            <span class="dot " onclick="currentSlide(3)"></span>
        </div>


    </div>
    <section class="logo-saponserd">
        <h2 class="heading-featured"> sponsored</h2>
        <div class="logo-marque">
            <img src="sponserd/+.jpg">
            <img src="sponserd/254e805fc27df499af428dfa9fa9cdf9c119a7a3-1280x720.png">
            <img src="sponserd/697_nike.jpg">
            <img src="sponserd/the-north-face.jpg">
        </div>
    </section>


    <section class="hero-section">
        <div class="hero-text-box">
            <p class="text"></p>
            <h3 class="hading-primary">our best sellers </h3>
            <p class="text1">check out our most popular products</p>
        </div>
        <div class="img-container">
            <figure class="img-item">
                <a href=""><img src="./New folder/image_e03388e3-e68d-4f58-9f94-3e2df8f4f03e.webp"
                        alt="printed bomber jacket"></a>
                <h4 class="descrption">printed bomber jacket</h4>
                <p class="price">50$</p>
            </figure>
            <figure class="img-item">
                <a href=""> <img src="./New folder/images.jpg" alt="shapewear top"></a>
                <h4 class="descrption">shapewear top</h4>
                <p class="price">40$</p>
            </figure>
            <figure class="img-item">
                <a href=""><img src="./New folder/HY2248-BLACK-1_d67808b4-e2db-4f02-b998-99c53b2bb3d9.jpg"
                        alt="long sleeve white dress paisley print"></a>
                <h4 class="descrption">long sleeve white dress paisley print</h4>
                <p class="price">50$</p>
            </figure>
            <figure class="img-item">
                <a href=""><img src="./New folder/S3cf68bf5045b43618233525d4ac5927c4.jpg_640x640Q90.jpg_.webp"
                        alt="soft leather biker jacket"></a>
                <h4 class="descrption">soft leather biker jacket</h4>
                <p class="price">70$</p>
            </figure>
        </div>
        <div class="img-container">
            <figure class="img-item">
                <a href=""> <img
                        src="./New folder/ssrco,classic_tee,womens,fafafa_ca443f4786,front_alt,square_product,600x600.jpg"
                        alt="edward scissorhands t shirt"></a>
                <h4 class="descrption">edward scissorhands t shirt</h4>
                <p class="price">100$</p>
            </figure>
            <figure class="img-item ">
                <a href=""><img class="img-sale" src="./New folder/s-23071764-here-now-original-imagts7enx7hu28f.webp"
                        alt="turtileneck knitted sweater"></a>
                <h4 class="descrption">turtileneck knitted sweater</h4>
                <p class="price">60$</p>
            </figure>
            <figure class="img-item">
                <a href=""><img src="./New folder/30-purple-dadaenterprise-original-imaghvhrsy5vbvkc.webp"
                        alt="mom jeans in purple overdyed"></a>
                <h4 class="descrption">mom jeans in purple overdyed</h4>
                <p class="price">30$</p>
            </figure>
            <figure class="img-item">
                <a href=""> <img src="./New folder/pfj2_1000x.webp" alt="vintage camo army jacket"></a>
                <h4 class="descrption">vintage camo army jacket</h4>
                <p class="price">250$</p>
            </figure>
        </div>
        <div class="img-sex">
            <div class="img-item img-fashion">
                <img class="fashion" src="./New folder/Clothes-Trends-Web-1.jpg">
                <div class="women-text">
                    <h4>Women</h4>
                    <p class="women-par">this is an optional category descrption. Explore the new autumn winter
                        collection.</p>
                    <a href="">shop now</a>
                </div>
            </div>
            <div class="img-item img-fashion">
                <img class="fashion" src="./New folder/00_social.webp">
                <div class="men-text">
                    <h4>Men</h4>
                    <p>this is an optional category descrption. Explore the new autumn winter collection.</p>
                    <a href="">shop now</a>
                </div>
            </div>
        </div>
        <div class="how-text-box">
            <p class="text"></p>
            <h3 class="hading-primary-2">new arrivals </h3>
            <p class="text1">check out our latest products</p>
            <a class="position" href=""> view more </a>
        </div>
        <div class="arrivals-container">
            <figure class="img-item img-items">
                <a href=""> <img src="./New folder/image_e03388e3-e68d-4f58-9f94-3e2df8f4f03e.webp"
                        alt="printed bomber jacket"></a>
                <h4 class="descrption-p">printed bomber jacket</h4>
                <p class="price">50$</p>
            </figure>
            <figure class="img-item img-items">
                <a href=""> <img src="./New folder/images.jpg" alt="shapewear top"></a>
                <h4 class="descrption-p">shapewear top</h4>
                <p class="price">40$</p>
            </figure>
            <figure class="img-item img-items">
                <a href=""> <img src="./New folder/HY2248-BLACK-1_d67808b4-e2db-4f02-b998-99c53b2bb3d9.jpg"
                        alt="long sleeve white dress paisley print"></a>
                <h4 class="descrption-p">long sleeve white dress paisley print</h4>
                <p class="price">50$</p>
            </figure>
        </div>
        <div class="arrivals-container">
            <figure class="img-item img-items">
                <a href=""><img
                        src="./New folder/ssrco,classic_tee,womens,fafafa_ca443f4786,front_alt,square_product,600x600.jpg"
                        alt="edward scissorhands t shirt"></a>
                <h4 class="descrption-p">edward scissorhands t shirt</h4>
                <p class="price">100$</p>
            </figure>
            <figure class="img-item img-items">
                <a href=""> <img src="./New folder/S3cf68bf5045b43618233525d4ac5927c4.jpg_640x640Q90.jpg_.webp"
                        alt="soft leather biker jacket"></a>
                <h4 class="descrption-p">soft leather biker jacket</h4>
                <p class="price">70$</p>
            </figure>

            <figure class="img-item img-items ">
                <a href=""> <img class="img-sale" src="./New folder/s-23071764-here-now-original-imagts7enx7hu28f.webp"
                        alt="turtileneck knitted sweater"></a>
                <h4 class="descrption-p">turtileneck knitted sweater</h4>
                <p class="price">60$</p>
            </figure>
        </div>
        <div class="cover">
            <img src="./New folder/what-to-wear-for-fashion-week.webp">
            <h1>
                seasonal<span> offer</span></h1>
            <p>black Friday Special 50% Off.</p><br>
            <a href="./balck friday.html">shop now</a>
        </div>
        <div class="hero-text-box">
            <p class="text"></p>
            <h3 class="hading-primary">The Journal </h3>
            <p class="text2">don't miss out on our latest articles and offres </p>
            <div class="journal">
                <figure class="img-item img-items">
                    <a href="./balck friday.html"> <img src="./New folder/54fdc12decad042920ceb0c8.webp"
                            alt="black Friday Special 50% Off."></a>
                    <h4 class="descrption-p">black Friday Special 50% Off.</h4>
                </figure>
                <figure class="img-item img-items">
                    <a href=""> <img src="./New folder/00_social.webp"
                            alt="10 things you didn't knowa about hoodies "></a>
                    <h4 class="descrption-p">10 things you didn't knowa about <br>
                        hoodies </h4>

                </figure>
                <figure class="img-item img-items">
                    <a href=""><img src="./New folder/473Wx593H-466762347-multi-MODEL.jpg"
                            alt="25 trends you should keep ane eye on"></a>
                    <h4 class="descrption-p">25 trends you should keep ane eye <br>
                        on</h4>

                </figure>
                <figure class="img-item img-items">
                    <a href=""> <img src="./New folder/8958.webp" alt="edward scissorhands t shirt"></a>
                    <h4 class="descrption-p">fashion bloggers share their <br>secrets</h4>
                </figure>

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



    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <script src="./New folder (2)/main.js"></script>


</body>

</html>