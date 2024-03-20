<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <link rel="stylesheet" href="css/part.css" />
    <title>association al amal</title>
    <style>
      * {
  padding: 0;
  margin: 0;
  box-sizing: border-box;
}

body {
  font-family: "Poppins", sans-serif;
}

.header {
  display: flex;
  justify-content: space-between;
  background-color: #204f01;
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
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 20px 0 0;
  z-index: 100;
  background-color: white;
}

.navbar .logo {
  width: 300px;
  height: 100px;
  overflow: hidden;
}

.navbar .logo img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.nav-links a {
  text-decoration: none;
  padding: 0 5px;
  color: black;
  font-size: 14px;
  font-weight: 600;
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
  background-color: #c81813;
  padding: 8px 20px;
  border-radius: 20px;
}

.first-button:hover {
  background-color: #a2140f;
  transform: scale(103%);
  cursor: pointer;
}
.first-button a {
  color: #fff;
}

.second-button {
  border: 1px solid #204f01;
  padding: 8px 20px;
  border-radius: 20px;
}

.second-button:hover {
  transform: scale(103%);
  cursor: pointer;
}

.second-button a {
  color: #204f01;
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
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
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
}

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

    </style>
  </head>
  <body>
    <div class="header" id="navbar">
      <div class="social-icons">
        <a href="#"><img src="email.svg" alt="" srcset="" /></a>
        <a href="#"><img src="facebook.svg" alt="" srcset="" /></a>
        <a href="#"><img src="instagram.svg" alt="" srcset="" /></a>
        <a href="#"><img src="linkedin.svg" alt="" srcset="" /></a>
      </div>
      <div class="menu-items">
        <a href="/donation">Don</a>
        <a href="">Nous rejoindre</a>
        <a href="">FAQ</a>
        <a href="">Contacts</a>
      </div>
    </div>

    <div class="navbar" id="navbar">
      <div class="logo">
        <a href="/"><img src="LOGO.png" alt="Logo" /></a>
      </div>
      <div class="nav-links">
        <a href="quiNousSomme.html">Qui nous sommes</a>
        <a href="/Cequenousfaisons">Ce que nous faisons</a>
        <a href="/Noussoutenir">Nous soutenir</a>
        <a href="/post">News</a>
      </div>

      <div class="nav-buttons">
        <div class="first-button">
          <a href="/donation.html" class="donate">FAIRE UN DON</a>
        </div>
        <div class="second-button">
          <a href="partenair" class="partner">Partenaire</a>
        </div>
      </div>

      <div class="hamburger-menu">
        <div class="bar"></div>
        <div class="bar"></div>
        <div class="bar"></div>
      </div>
    </div>

    <div class="side-menu">
      <!-- Your mobile menu items -->
      <a href="/quiNousSomme">Qui nous sommes</a>
      <a href="/Cequenousfaisons">Ce que nous faisons</a>
      <a href="/Noussoutenir">Nous soutenir</a>
      <a href="/post">News</a>
      <a href="/donation">faire un don</a>
      <a href="/partenair">partenaire</a>
    </div>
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
          <h2 style="color: #008800">IMPACT SOCIAL</h2>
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
          <h2 style="color: #008800">RESPONSABILITÉ SOCIALE:</h2>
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
          <h2 style="color: #008800">EXPERTISE</h2>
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
              <a href="#">Telephone: 06 38 01 49 69</a>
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
            </li>

            <li>
              <a href="#">Linkedin</a>
            </li>

            <li>
              <a href="#">Instagram</a>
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
  </body>
</html>