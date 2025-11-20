<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <link rel="stylesheet" href="css/part.css" />
    <title>AIAIS</title>
    <style>
      * {
  padding: 0;
  margin: 0;
  box-sizing: border-box;
}

body {
  font-family: "Poppins", sans-serif;
}
a{
  text-decoration: none;
}

.header {
  display: flex;
  justify-content: space-between;
  background-color: #a2140f;
  top: 0;
  left: 0;
  width: 100%;
  align-items: center;
  transition: top 0.5s;
  height: 50px;
  padding: 0 20px;
  z-index: 1000;
}

.sticky {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
}

.social-icons,
.menu-items {
  display: flex;
  align-items: center;
  justify-content: center;
}

.social-icons a img {
  width: 20px;
  height: 20px;
}

.menu-items a,
.social-icons a {
  color: #fff;
  padding: 0 10px;
  text-decoration: none;
  font-size: 14px;
}

.navbar {
  display: flex !important;
  align-items: center;
  justify-content: space-between;
  padding: 10px 40px 10px 30px;
  z-index: 1000;
  width: 100% !important;
  margin: 0 !important;
  left: 0;
  right: 0;
  background: transparent !important;
  border: none !important;
  box-shadow: none !important;
  backdrop-filter: none !important;
  -webkit-backdrop-filter: none !important;
  border-radius: 0 !important;
  transition: all 0.35s ease;
  position: sticky;
  top: 20px;
  box-sizing: border-box;
}

.navbar.sticky {
  position: fixed !important;
  top: 0 !important;
  left: 0 !important;
  transform: translateX(0) !important;
  width: 100% !important;
  border-radius: 0 !important;
  margin: 0 !important;
  padding: 8px 40px;
  background: white !important;
  border: none !important;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1) !important;
  backdrop-filter: none !important;
  -webkit-backdrop-filter: none !important;
}

.navbar.sticky .nav-links a {
  color: #1f2430 !important;
}

.navbar.sticky .nav-links a:hover {
  background: rgba(0, 0, 0, 0.05) !important;
  color: #1f2430 !important;
}

.navbar.sticky .second-button {
  border-color: #1f2430 !important;
}

.navbar.sticky .second-button a {
  color: #1f2430 !important;
}

.navbar.sticky .second-button:hover {
  background: rgba(0, 0, 0, 0.05) !important;
  border-color: #1f2430 !important;
}

.navbar .logo {
  width: 250px;
  height: 80px;
  overflow: hidden;
}

.navbar .logo img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.nav-links {
  display: flex;
  align-items: center;
  gap: 8px;
}

.nav-links a {
  text-decoration: none;
  padding: 8px 16px;
  color: white;
  font-size: 14px;
  font-weight: 500;
  transition: all 0.3s ease;
  border-radius: 8px;
}

.nav-links a:hover {
  background: rgba(255, 255, 255, 0.1);
  color: white;
}

.nav-buttons {
  display: flex;
  gap: 10px;
}

.first-button a,
.second-button a {
  text-decoration: none;
}

.first-button {
  background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
  padding: 10px 24px;
  border-radius: 12px;
  transition: all 0.3s ease;
  box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.first-button:hover {
  background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
  transform: translateY(-2px);
  box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
  cursor: pointer;
}
.first-button a {
  color: #fff;
  font-weight: 600;
}

.second-button {
  border: 1px solid rgba(255, 255, 255, 0.3);
  padding: 10px 24px;
  border-radius: 12px;
  transition: all 0.3s ease;
  background: rgba(255, 255, 255, 0.05);
}

.second-button:hover {
  background: rgba(255, 255, 255, 0.1);
  transform: translateY(-2px);
  cursor: pointer;
  border-color: rgba(255, 255, 255, 0.5);
}

.second-button a {
  color: white;
  font-weight: 500;
}

.hamburger-menu {
  display: none;
}

.side-menu {
  position: fixed;
  top: 0;
  left: -300px;
  width: 300px;
  height: 100%;
  background-color: #fff;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
  transition: left 0.3s ease-in-out;
  z-index: 1000;
  display: flex !important;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}
.header .date-time {
  color: #fff;
  font-size: 14px;
}
.side-menu a {
  text-decoration: none;
  color: #333;
  font-size: 18px;
  padding: 40px 0;
}
.side-menu.show {
  left: 0;
}

@media only screen and (max-width: 900px) {
  .header {
    display: none;
  }

  .navbar {
    position: relative;
  }

  .nav-links {
    display: none;
  }
  .first-button,
  .second-button {
    display: none;
  }

  .navbar .logo {
    width: 250px;
    height: 100px;
    overflow: hidden;
  }

  .hamburger-menu {
    width: 30px;
    height: 20px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    cursor: pointer;
  }

  .bar {
    width: 100%;
    height: 4px;
    background-color: #333;
    transition: transform 0.3s ease;
  }
}
.page-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  /* padding: 50px; */
  width: 100%;
  height: 50rem;
}

.page-content h1 {
  font-weight: bold;
  font-size: 3rem;
  position: absolute;
  background-color: #204f01;
  color: white;
  padding: 10px 20px;
  border-radius: 10px;
  z-index: 10000;
}

.page-content img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  filter: blur(3px);
}

.info-card {
  display: flex;
  border: none;
  padding: 10px;

  margin-top: 50px;
}

.info-card img {
  max-width: 50%;
}

.text-content {
  padding-left: 20px;
}
.section2 {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding-right: 50px; /* Add padding as needed */
  width: 100%; /* Take full width */
  box-sizing: border-box; /* Include padding in width calculation */
}

.info-card {
  display: flex;
  border: none;
  padding: 10px;
  max-width: 100%; /* Set a maximum width for better responsiveness */
}

.mission-statement {
  margin-top: 20px;
  font-size: 16px;
  line-height: 1.5;
  margin: 0 auto;
  max-width: 700px;
}

.mission-statement p {
  margin-bottom: 20px;
}
.section2 .info-card {
  flex-direction: row-reverse;
}

.section2 .info-card img {
  max-width: 50%;
  border-radius: 10px;
}

.engagement-statement {
  margin-top: 40px;
  font-size: 16px;
  line-height: 1.5;
  margin: 0 auto;
  max-width: 800px;
  padding-right: 20px;
}

.engagement-statement p {
  margin-bottom: 20px;
}

.section3 {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 50px; /* Add padding as needed */
  width: 100%; /* Take full width */
  box-sizing: border-box; /* Include padding in width calculation */
}

.section3 .info-card img {
  max-width: 50%;
  border-radius: 0 222px 0 0; /* Adjust border-radius */
}

.section3 .text-content {
  padding-left: 20px; /* Adjust padding */
  max-width: 50%; /* Allow text to take up to 50% of the width */
}
.section1,
.section2,
.section3 {
  opacity: 0;
  transform: translateY(
    20px
  ); /* Optional: Add a slight upward translation effect */
  transition: opacity 2s, transform 2s;
}

/* Apply the fade-in animation when the elements come into view */
.section1.show,
.section2.show,
.section3.show {
  opacity: 1;
  transform: translateY(0);
}

.experience-statement {
  margin-top: 40px;
  font-size: 16px;
  line-height: 1.5;
  margin: 0 auto;
  max-width: 800px;
  padding-right: 20px;
}

.experience-statement p {
  margin-bottom: 20px;
}
/* ========================== */

h2{
  text-align:center;
  padding: 20px;
}

.slick-slide {
  margin: 0px 20px;
  display: flex;
  flex-direction: column; /* Added to center vertically */
  justify-content: center;
  align-items: center;
}

.slick-slide img {
  width: 100%;
  max-height: 200px; /* Set the maximum height for the images */
  object-fit: contain; /* This will maintain the aspect ratio without cropping */
}

.slick-slider
{
    position: relative;
    display: block;
    box-sizing: border-box;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
            user-select: none;
    -webkit-touch-callout: none;
    -khtml-user-select: none;
    -ms-touch-action: pan-y;
        touch-action: pan-y;
    -webkit-tap-highlight-color: transparent;
}

.slick-list
{
    position: relative;
    display: block;
    overflow: hidden;
    margin: 0;
    padding: 0;
}
.slick-list:focus
{
    outline: none;
}
.slick-list.dragging
{
    cursor: pointer;
    cursor: hand;
}

.slick-slider .slick-track,
.slick-slider .slick-list
{
    -webkit-transform: translate3d(0, 0, 0);
       -moz-transform: translate3d(0, 0, 0);
        -ms-transform: translate3d(0, 0, 0);
         -o-transform: translate3d(0, 0, 0);
            transform: translate3d(0, 0, 0);
}

.slick-track
{
    position: relative;
    top: 0;
    left: 0;
    display: flex;
    align-items: center;
}
.slick-track:before,
.slick-track:after
{
    display: table;
    content: '';
}
.slick-track:after
{
    clear: both;
}
.slick-loading .slick-track
{
    visibility: hidden;
}

.slick-slide
{
    display: none;
    float: left;
    height: 100%;
    min-height: 1px;
}
[dir='rtl'] .slick-slide
{
    float: right;
}
.slick-slide img
{
    display: block;
}
.slick-slide.slick-loading img
{
    display: none;
}
.slick-slide.dragging img
{
    pointer-events: none;
}
.slick-initialized .slick-slide
{
    display: block;
}
.slick-loading .slick-slide
{
    visibility: hidden;
}
.slick-vertical .slick-slide
{
    display: block;
    height: auto;
    border: 1px solid transparent;
}
.slick-arrow.slick-hidden {
    display: none;
}

/* ======================== */
.footer {
  background-color: #1a252e;
  margin-top: 40px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

.footer .footer-container {
  display: grid;
  grid-template-columns: 1fr 1fr 1fr;
  gap: 20px;
  padding: 20px 0;
}

.footer .info h1,
.footer .socials h1,
.footer .don h1 {
  font-size: 24px;
  font-weight: bold;
  color: #fff;
  padding: 10px 0;
}

.footer .info li,
.footer .socials li {
  list-style: none;
  font-size: 14px;
  color: #fff;
  padding: 10px 0;
}

.footer .info a,
.footer .socials a {
  text-decoration: none;
  color: #fff;
}

.footer .don h3,
.footer .don p {
  color: #e0e0e0;
  font-size: 14px;
}

.footer .don .don-online {
  padding: 20px 0;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.footer .don .don-online a {
  text-decoration: none;
  color: #fff;
  font-size: 14px;
  background-color: #a2140f;
  padding: 10px 20px;
  border-radius: 10px;
  width: 130px;
  margin-top: 10px;
}

@media only screen and (max-width: 900px){
    .info-card {
        flex-direction: column; /* Stack image and text content vertically */
        align-items: center; /* Center align items */
      }
    
      .info-card img {
        max-width: 100%; /* Make the image take full width */
      }
    
      .text-content {
        padding-left: 0; /* Remove left padding */
        padding-top: 20px; /* Add some top padding for spacing */
        text-align: center; /* Center align text content */
      }
    
      .section2 .info-card,
      .section3 .info-card {
        flex-direction: column; /* Stack image and text content vertically */
      }
      .section2, .section3{
        padding: 0 !important;
      }
      .section2 .info-card img,
      .section3 .info-card img {
        max-width: 100%; /* Make the image take full width */
        border-radius: 10px; /* Add border-radius for better appearance */
      }
    
      .section3 .text-content {
        max-width: 100%; /* Allow text to take full width */
        padding-left: 0; /* Remove left padding */
        padding-top: 20px; /* Add some top padding for spacing */
        text-align: center; /* Center align text content */
      }
    .footer{
        padding: 0 20px;
    }
    .footer .socials {
        display: none;
      }
    
      .footer .footer-container {
        grid-template-columns: 1fr 1fr;
        padding: 0 20px;
      }
    
      .footer .info h1,
      .footer .don h1{
        font-size: 16px;
      }

      .footer .don .don-online{
        display: none;
      }
    }

    .social-icons a:nth-child(1) img{
        width: 25px;
        height: 25px;
    }
    
    .show{
      display:flex !important;
    }

    </style>
    <link rel="stylesheet" href="{{ asset('css/index.css')}}" />
  </head>
  <body>
    @include('partials.navbar')
    
    <div class="section1">
      <div class="page-content">
        <h1>Partenariat</h1>
        <img src="partenaire1.jpg" alt="" />
      </div>
      <div class="info-card">
        <img
          src="/partenaire2.jpg"
          alt="People working together"
          style="border-radius: 10px"
        />
        <div class="text-content">
          <h2 style="color: #204F01">IMPACT SOCIAL</h2>
          <div class="mission-statement">
            <p>
              En collaborant avec notre centre Al Amal, vous avez l'opportunité
              unique de faire une réelle différence dans la vie des jeunes
              orphelins pour les plus vulnérables au Maroc. Notre mission est
              axée sur l'amélioration des conditions de vie de ces jeunes, en
              leur offrant un soutien précieux pour leur intégration
              socio-économique.
            </p>
            <p>
              En investissant dans notre association, vous contribuez
              directement à briser le cycle de la précarité, à offrir des
              opportunités aux jeunes défavorisés et à leur donner les moyens de
              bâtir un avenir meilleur.
            </p>
          </div>
        </div>
      </div>
    </div>
    <div class="section2">
      <div class="info-card">
        <img src="partenaire3.jpg" alt="Image description" />
        <div class="text-content">
          <h2 style="color: #204F01">RESPONSABILITÉ SOCIALE:</h2>
          <div class="engagement-statement">
            <p>
              Entant qu'entreprise ou organisation, votre engagement avec notre
              association renforce votre image en tant qu'acteur socialement
              responsable. Vous démontrez votre volonté d'apporter une
              contribution significative à la société en vous associant à une
              organisation qui œuvre pour le bien-être des jeunes en situation
              précaire.
            </p>
            <p>
              Cette responsabilité sociale renforce votre réputation et peut
              susciter une plus grande fidélité de la part de vos clients,
              partenaires et employés, car ils voient que vous prenez des
              mesures concrètes pour le bien-être de la communauté.
            </p>
          </div>
        </div>
      </div>
    </div>
    <div class="section3">
      <div class="info-card">
        <img
          src="partenaire4.jpg"
          alt="People working together"
          style="border-radius: 10px"
        />
        <div class="text-content">
          <h2 style="color: #204F01">EXPERTISE</h2>
          <div class="experience-statement">
            <p>
              Notre expérience et notre réseau solide dans le domaine social au
              Maroc vous donnent accès à cette expertise. Nous comprenons les
              défis et les opportunités uniques liés à l'inclusion sociale au
              Maroc, et nous avons développé notre programme efficace pour faire
              face à ces défis.
            </p>
            <p>
              En travaillant ensemble, nous pouvons échanger des connaissances.
            </p>
          </div>
        </div>
      </div>
    </div>


    <div class="container">
      <h2>Nos partenaires</h2>
      <section class="customer-logos slider">
        <div class="slide"><img src="/partenaire/logo1.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo2.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo3.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo4.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo5.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo6.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo7.jpeg" alt="lo"> </div>
        <div class="slide"><img src="/partenaire/logo8.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo9.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo10.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo11.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo12.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo13.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo14.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo15.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo16.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo17.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo18.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo19.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo20.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo21.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo22.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo23.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo24.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo25.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo26.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo27.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo28.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo29.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo30.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo31.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo32.png" alt=""> </div>
        <div class="slide"><img src="/partenaire/logo33.png" alt=""> </div>
      </section>
    </div>
          
    <div class="footer">
      <div class="footer-container">
        <div class="info">
          <h1>Contact</h1>
          <ul>
            <li>
              <a
                href="https://www.google.com/maps/place/Association+initiative+al+amal+pour+l%E2%80%99int%C3%A9gration+sociale/@33.5803527,-7.6402854,17z/data=!3m1!4b1!4m6!3m5!1s0xda7d3004054250b:0x2953bda3c7954307!8m2!3d33.5803483!4d-7.6377105!16s%2Fg%2F11vqsc8g4d?entry=ttu"
                target="_blank"
                >Adresse:45 Bd Bir Anzarane <br />
                1er étage N°1 Maarif Casablanca</a
              >
            </li>

           

            <li>
              <a href="#">Telephone: 06 14 12 84 81</a>
            </li>

            <li>
              <a href="#">Phone: 05 26 62 26 26</a>
            </li>
            <li>
              <a
                href="https://mail.google.com/mail/?view=cm&fs=1&to=contact.aiais@gmail.com"
                target="_blank"
                >Email: contact.aiais@gmail.com</a
              >
            </li>
          </ul>
        </div>
        <div class="socials">
          <h1>Réseaux Sociaux</h1>
          <ul>
            <li>
              <a href="https://web.facebook.com/Hani.elharraq" target="_blank"
                >facebook</a
              >
            <li>
              <a href="https://www.linkedin.com/in/association-initiative-al-amal-pour-l-int%C3%A9gration-sociale-6569662b5/"
                >Linkedin</a
              >
            <li>
              <a href="https://www.instagram.com/initiative_alamal_association_/"
                >Instagram</a
              >
            </li>
          </ul>
        </div>
        <div class="don">
          <h1>Donation</h1>
          <h3>voulez-vous faire une Donation?</h3>
          <p>Voila notre RIB: 011 780 0000772000006736 41</p>
          <div class="don-online">
            <h3>ou tu peux faire un don en ligne?</h3>
            <a class="first-button" href="/donation">Faire un don</a>
          </div>
        </div>
      </div>
    </div>
    <script
      type="text/javascript"
      src="https://code.jquery.com/jquery-3.6.0.min.js"
    ></script>
    <script
      type="text/javascript"
      src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"
    ></script>
    <script>
      window.onscroll = function () {
        const navbar = document.getElementById("navbar");
        const headerHeight = document.querySelector(".header").offsetHeight;

        if (window.pageYOffset >= headerHeight) {
          navbar.classList.add("sticky");
        } else {
          navbar.classList.remove("sticky");
        }
      };

      document.addEventListener("DOMContentLoaded", function () {
        const sections = document.querySelectorAll(
          ".section1, .section2, .section3"
        );

        function checkVisibility() {
          sections.forEach((section) => {
            const rect = section.getBoundingClientRect();
            const isVisible = rect.top <= window.innerHeight * 0.75;

            if (isVisible) {
              section.classList.add("show");
            }
          });
        }

        // Initial check on page load
        checkVisibility();

        // Check visibility on scroll
        window.addEventListener("scroll", function () {
          checkVisibility();
        });
      });
    </script>
    <script>
      window.addEventListener("scroll", function () {
        const header = document.querySelector(".header");
        const navbar = document.querySelector(".navbar");
        const sticky = navbar.offsetTop;

        if (window.pageYOffset > sticky) {
          navbar.classList.add("sticky");
          header.style.transform = "translateY(-100%)";
        } else {
          navbar.classList.remove("sticky");
          header.style.transform = "translateY(0)";
        }
      });

      const header = document.querySelector(".header");
      header.style.transition = "transform 0.3s ease";

      document
        .querySelector(".hamburger-menu")
        .addEventListener("click", function () {
          this.classList.toggle("active");
        });

      new Glide(".glide").mount();
    </script>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
     <script src="welcome.js"></script>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
 
     <script>
       $(document).ready(function () {
         // Toggle Side Menu
         $(".hamburger-menu").click(function (event) {
           event.stopPropagation(); // Prevent the click event from reaching the document
           $(".side-menu").toggleClass("show");
         });
  
         // Close Side Menu when clicking outside of it
         $(document).click(function (event) {
           if (
             !$(event.target).closest(".side-menu").length &&
             !$(event.target).closest(".hamburger-menu").length
           ) {
             $(".side-menu").removeClass("show");
           }
         });
       });
     </script>
     <script src="js/app.js"></script>
     <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <script>
     $(document).ready(function () {
         $('#payment-form').submit(function (e) {
             var name = $('#name').val();
             var amount = $('#amount').val();
             
             if (!name || !amount) {
                 alert('Veuillez remplir tous les champs.');
                 e.preventDefault(); // Prevent form submission
             } else if (amount < 1) {
                 alert('Le montant doit être supérieur à 0.');
                 e.preventDefault(); // Prevent form submission
             }
         });
     });
 </script>
 <script>
   window.addEventListener("scroll", function() {
     const header = document.querySelector('.header');
     const navbar = document.querySelector('.navbar');
     const sticky = navbar.offsetTop;
 
     if (window.pageYOffset > sticky) {
         navbar.classList.add("sticky");
         header.style.transform = "translateY(-100%)";
     } else {
         navbar.classList.remove("sticky");
         header.style.transform = "translateY(0)";
     }
 });
 
 const header = document.querySelector('.header');
 header.style.transition = "transform 0.3s ease";
 
 
 document.querySelector('.hamburger-menu').addEventListener('click', function() {
     this.classList.toggle('active');
   });
 
 
 
 new Glide('.glide').mount()
 </script>


   <script>
          $(document).ready(function(){
          $('.customer-logos').slick({
              slidesToShow: 6,
              slidesToScroll: 1,
              autoplay: true,
              autoplaySpeed: 1500,
              arrows: false,
              dots: false,
              pauseOnHover: false,
              responsive: [{
                  breakpoint: 768,
                  settings: {
                      slidesToShow: 4
                  }
              }, {
                  breakpoint: 520,
                  settings: {
                      slidesToShow: 3
                  }
              }]
          });
      });
   </script>
   <script>
  function updateTime() {
    const dateElement = document.getElementById('date');
    const timeElement = document.getElementById('time');
    const now = new Date();

    // Format the date as 'Day, Month Date, Year'
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    dateElement.textContent = now.toLocaleDateString(undefined, options);

    // Format the time as 'HH:MM:SS AM/PM'
    timeElement.textContent = now.toLocaleTimeString(undefined, {
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit',
      hour12: true
    });
  }

  setInterval(updateTime, 1000); // Update every second
  updateTime(); // Initial call to display the date and time immediately
</script>
<script>
  window.addEventListener("scroll", function() {
    const header = document.querySelector('.header');
    const navbar = document.querySelector('.navbar');
    const scrollPosition = window.pageYOffset || document.documentElement.scrollTop;

    if (scrollPosition > 100) {
        navbar.classList.add("sticky");
        if (header) {
          header.style.transform = "translateY(-100%)";
        }
    } else {
        navbar.classList.remove("sticky");
        if (header) {
          header.style.transform = "translateY(0)";
        }
    }
});

const header = document.querySelector('.header');
if (header) {
  header.style.transition = "transform 0.3s ease";
}

if (document.querySelector('.hamburger-menu')) {
  document.querySelector('.hamburger-menu').addEventListener('click', function() {
    this.classList.toggle('active');
  });
}
</script>

       <script src="https://code.jquery.com/jquery-2.2.0.min.js" type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.6.0/slick.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" rel="stylesheet">
  </body>
</html>