HTML CODE (HOME PAGE)
1. Document Type Declaration:
<!DOCTYPE html>
=> It specifies the document type and version of HTML used.

2. HTML Root Element:
<html lang="en">
=> It defines the root element of the HTML document and specifies the document's language as English.

3. Head Section:
<head>
    <meta charset="UTF-8">  <!--Defines the character encoding for the document as UTF-8. -->
    <meta name="viewport" content="width=, initial-scale=1.0"> <!-- Specifies the viewport settings for responsive design. -->
    <title>NEXT Website</title>  <!--Sets the title of the webpage displayed in the browser's title bar -->
    <link rel="stylesheet" href="style.css"> <!--Links an external CSS file for styling the HTML elements. --> 
    <link rel="preconnect" href="https://fonts.googleapis.com"> <!--Specifies preconnect hints for faster font loading-->
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> <!--Specifies preconnect hints for faster font loading-->
<link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans:wght@100..900&display=swap" rel="stylesheet"> <!--Links the Google Fonts stylesheet to import the 'Kumbh Sans' font family-->
</head>
=> This head contains metadata and links to external resources like CSS and fonts.

4. Body Section:
=> Contains the visible content of the webpage.

a. <!--Navbar Section-->
<nav class="navbar">
        <div class="navbar__container">
            <a href="/" id="navbar__logo">NEXT-GEN</a>
            <div class="navbar__toggle" id="mobile-menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
            <ul class="navbar__menu">
                <li class="navbar__item">
                    <a href="/index.html" class="navbar__links">Home</a>
                </li>
                <li class="navbar__item">
                    <a href="/tech.html" class="navbar__links">Products</a>
                </li>
                <li class="navbar__item">
                    <a href="/products.html" class="navbar__links">Tech</a>
                </li>
                <li class="navbar__btn">
                    <a href="/signup.html" class="button">Sign Up</a>
                </li>
                <li class="navbar__btn">
                    <a href="/signup.html" class="button">Sign In</a>
                </li>
            </ul>
        </div>  
    </nav>

=> Represents the navigation bar of the website.

b. <!--Hero Section-->
<div class="main">
        <div class="main__container">
            <div class="main__content">
                <h1>NEXT GENERATION</h1>
                <h2>TECHNOLOGY</h2>
                <p>See what makes us different</p>
                <button class="main__btn"><a href="/tech.html">Get Started</a></button>
            </div>
            <div class="main__img--container">
                <img src="images/pic1.svg" alt="pic" id="main__img">
            </div>
        </div>
    </div>

=> Displays the hero/banner section with a title, subtitle, and call-to-action button.

c. <!--Services Section-->
<div class="services">
        <h1>See what the hype is about</h1>
        <div class="services__container">
            <div class="services__card">
                <h2>Experience Bliss</h2>
                <p>AI Powered Technology</p>
                <button>Get Started</button>
            </div>
            <div class="services__card">
                <h2>Are you Ready?</h2>
                <p>Take the Leap</p>
                <button>Get Started</button>
            </div>
        </div>
    </div>

=> Showcases the services or features of the website.

<!--Footer Section-->
<div class="footer__container">
        <div class="footer__links">
            <div class="footer__link--wrapper">
                <div class="footer__link--items">
                    <h2>About Us</h2>
                    <a href="/">How it Works</a>
                    <a href="/">Testimonials</a>
                    <a href="/">Careers</a>
                    <a href="/">Investments</a>
                    <a href="/">Terms of Services</a>
                </div>
                <div class="footer__link--items">
                    <h2>Contact Us</h2>
                    <a href="/">Contact</a>
                    <a href="/">Support</a>
                    <a href="/">Destinations</a>
                    <a href="/">Sponsorships</a>
                </div>
            </div>
            <div class="footer__link--wrapper">
                <div class="footer__link--items">
                    <h2>Videos</h2>
                    <a href="/">Submit Video</a>
                    <a href="/">Ambassadors</a>
                    <a href="/">Agency</a>
                    <a href="/">Influencer</a>
                </div>
                <div class="footer__link--items">
                    <h2>Social Media</h2>
    <a href="https://www.instagram.com">Instagram</a>
    <a href="https://www.facebook.com/profile.php?id=61557601590970">Facebook</a>
    <a href="https://www.youtube.com/">YouTube</a>
    <a href="https://twitter.com/home">Twitter</a>
                </div>
            </div>
        </div>
        <div class="social__media">
            <div class="social__media--wrap">
                <div class="footer__logo">
                    <a href="/" id="footer__logo"><i class="fas faa-gem"></i>NEXT</a>
                </div>
                <p class="website__right">NEXT 2024. All rights reserved</p>
                <div class="social__icons">
                    <a href="/" class="social__icon--link" target="_blank"><i class="fab fa-facebook"></i></a>
                    <a href="/" class="social__icon--link" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="/" class="social__icon--link" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="/" class="social__icon--link" target="_blank"><i class="fab fa-linkedin"></i></a>
                    <a href="/" class="social__icon--link" target="_blank"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>

=> Contains information like links, social media icons, and copyright.

d. <!--Script-->
<script src="app.js"></script>
=> Links an external JavaScript file for dynamic functionality.

HTML CODE (SIGN IN PAGE)