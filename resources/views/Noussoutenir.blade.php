<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/help.css" />
    <style>
      * {
    padding: 0;
    margin: 0;
    box-sizing: border-box;
  }
 
  body {
    font-family: "Poppins", sans-serif;
  }
 
 
  .header .date-time {
  color: #fff;
  font-size: 14px;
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
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
  }
 
  .side-menu a{
    text-decoration: none;
    color: #333;
    font-size: 18px;
    padding: 40px 0;
  }
  .side-menu.show {
    left: 0; 
  }

  /* Modern Hero Section for Nous Soutenir Page */
  .support-hero-section {
    position: absolute !important;
    top: 50px !important;
    left: 0 !important;
    width: 100% !important;
    height: calc(100vh - 50px) !important;
    min-height: calc(100vh - 50px) !important;
    z-index: 1;
  }

  .support-hero-background {
    position: relative;
    width: 100% !important;
    height: calc(100vh - 50px) !important;
    min-height: calc(100vh - 50px) !important;
    max-height: calc(100vh - 50px) !important;
    background-image: url('/team_2025.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: scroll;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
  }

  .support-hero-background::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(
      135deg,
      rgba(32, 79, 1, 0.85) 0%,
      rgba(200, 24, 19, 0.75) 50%,
      rgba(32, 79, 1, 0.65) 100%
    );
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
  }

  .support-hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: transparent;
    z-index: 1;
  }

  .support-hero-content {
    position: relative;
    z-index: 300;
    max-width: 900px;
    padding: 150px 40px 80px 40px;
    text-align: center;
    color: white;
  }

  .support-hero-title {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 24px;
    line-height: 1.2;
    text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    letter-spacing: -0.5px;
  }

  .support-hero-description {
    font-size: 1.25rem;
    line-height: 1.8;
    margin-bottom: 40px;
    opacity: 0.95;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
  }

  .support-hero-spacer {
    height: calc(100vh - 50px);
  }
 
  .section{
    margin-top: calc(100vh - 50px);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    width: 100%;
    position: relative;
    z-index: 2;
    background-color: #f6f7fb;
    padding: 40px 0;
  }
 
/* Modern Section Header */
.section-header {
  text-align: center;
  margin-bottom: 60px;
  max-width: 800px;
  margin-left: auto;
  margin-right: auto;
}

.section-header h1 {
  font-size: 2.5rem;
  font-weight: 700;
  color: #1f2430;
  margin-bottom: 20px;
  line-height: 1.2;
}

.section-subtitle {
  font-size: 1.15rem;
  color: #4b5563;
  line-height: 1.6;
  font-weight: 300;
}

.section .cards{
    margin-top: 2rem;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 30px;
    justify-content: center;
    max-width: 1200px;
    margin-left: auto;
    margin-right: auto;
    padding: 0 20px;
}
 
.section .cards .card{
    width: 100%;
    min-height: 380px;
    background-color: #ffffff;
    border-radius: 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    gap: 0;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    border: 1px solid rgba(32, 79, 1, 0.1);
    padding: 40px 30px;
    position: relative;
    overflow: hidden;
}

.section .cards .modern-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 40px rgba(32, 79, 1, 0.15);
  border-color: rgba(200, 24, 19, 0.3);
}

.card-icon-wrapper {
  width: 80px;
  height: 80px;
  background: linear-gradient(135deg, rgba(32, 79, 1, 0.1) 0%, rgba(200, 24, 19, 0.1) 100%);
  border-radius: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 25px;
  transition: all 0.3s ease;
}

.modern-card:hover .card-icon-wrapper {
  background: linear-gradient(135deg, rgba(32, 79, 1, 0.2) 0%, rgba(200, 24, 19, 0.2) 100%);
  transform: scale(1.1);
}
 
.card-icon{
    width: 50px;
    height: 50px;
    object-fit: contain;
}

.card-content {
  text-align: center;
  flex-grow: 1;
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.card-content h2 {
  font-size: 1.5rem;
  font-weight: 600;
  color: #1f2430;
  margin: 0;
}

.card-content p {
  font-size: 1rem;
  color: #4b5563;
  line-height: 1.6;
  margin: 0;
}

.card-button {
  margin-top: 25px;
  padding: 12px 32px;
  background: linear-gradient(135deg, #204f01 0%, #3b7c10 100%);
  color: #ffffff;
  text-decoration: none;
  border-radius: 30px;
  font-weight: 600;
  font-size: 0.95rem;
  transition: all 0.3s ease;
  display: inline-block;
  box-shadow: 0 4px 15px rgba(32, 79, 1, 0.2);
}

.card-button:hover {
  background: linear-gradient(135deg, #c81813 0%, #f6574e 100%);
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(200, 24, 19, 0.3);
  color: #ffffff;
}
 
.card a{
    text-decoration: none;
    color: #fff;
    font-size: 18px;
    padding: 10px 20px;
    border-radius: 10px;
}
 
.card:nth-child(1) a{
    background-color: #c81813;
}
.card:nth-child(2) a{
    background-color: #204F01;
}
.card:nth-child(3) a{
    background-color: #0D56BF;
}
 
.text{
    font-size: 18px;
    margin-top: 4rem;
    text-align: center;
    width: 90%;
    line-height: 1.5;
    letter-spacing: .5px;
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
    .footer .don h1{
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
    
    .footer .don h3, .footer .don p {
      color: #e0e0e0;
      font-size: 14px;
    }
    
    .footer .don .don-online{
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
    

@media only screen and (max-width: 900px) {
  .section .cards .card{
    width: auto;
    height: 300px;
    background-color: #F6F6F6;
    border-radius: 10px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 20px;
}

  .text{
    text-align: left;
  }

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

    .section > h1{
      text-align: center;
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
 

#disabled {
  color: #fff;
  background-color: #888;
  cursor: not-allowed; 
}

/* Responsive Styles for Modern Cards */
@media (max-width: 768px) {
  .support-hero-background {
    min-height: 70vh;
    background-attachment: fixed;
  }
  
  .support-hero-spacer {
    height: 70vh;
  }

  .support-hero-title {
    font-size: 2.5rem;
    margin-bottom: 20px;
  }

  .support-hero-description {
    font-size: 1rem;
    padding: 0 20px;
  }

  .support-hero-content {
    padding: 60px 20px;
  }

  .section {
    margin-top: 70vh;
  }

  .section-header h1 {
    font-size: 2rem;
  }

  .section-subtitle {
    font-size: 1rem;
  }

  .section .cards {
    grid-template-columns: 1fr;
    gap: 25px;
    padding: 0 15px;
  }

  .section .cards .card {
    min-height: auto;
    padding: 30px 20px;
  }

  .card-icon-wrapper {
    width: 70px;
    height: 70px;
    margin-bottom: 20px;
  }

  .card-icon {
    width: 40px;
    height: 40px;
  }

  .card-content h2 {
    font-size: 1.3rem;
  }

  .card-content p {
    font-size: 0.95rem;
  }
}

    </style>
    <link rel="stylesheet" href="{{ asset('css/index.css')}}" />
    <title>AIAIS</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
  </head>
  <body>
    @include('partials.navbar')
     
    <!-- Hero Section with Background Image -->
    <div class="support-hero-section">
      <div class="support-hero-background">
        <div class="support-hero-overlay"></div>
        <div class="support-hero-content">
          <h1 class="support-hero-title">Nous Soutenir</h1>
          <p class="support-hero-description">
            Ensemble, nous changeons profondément la vie des personnes et des communautés vulnérables. Votre soutien fait la différence pour créer un avenir meilleur.
          </p>
        </div>
      </div>
    </div>

    <!-- Spacer to push section below hero -->
    <div class="support-hero-spacer"></div>

    <div class="section">
      <div class="section-header">
        <h1>Ce que vous pouvez faire pour nous soutenir?</h1>
        <p class="section-subtitle">Ensemble, nous changeons profondément la vie des personnes et des communautés vulnérables</p>
      </div>
      <div class="cards">
        <div class="card modern-card">
          <div class="card-icon-wrapper">
            <img src="don.png" alt="Faire un don" class="card-icon" />
          </div>
          <div class="card-content">
            <h2>Faire un don</h2>
            <p>
              Vous pouvez faire un don pour nous aider à financer nos projets et offrir un avenir meilleur aux jeunes orphelins.
            </p>
          </div>
          <a href="donation" class="card-button">Faire un don</a>
        </div>
        <div class="card modern-card">
          <div class="card-icon-wrapper">
            <img src="become_partner.png" alt="Devenir partenaire" class="card-icon" />
          </div>
          <div class="card-content">
            <h2>Devenir partenaire</h2>
            <p>
              Nous ne pouvons pas le faire seuls, nous avons besoin de votre aide pour créer des opportunités durables.
            </p>
          </div>
          <a href="partenair" class="card-button">Devenir partenaire</a>
        </div>
        <div class="card modern-card">
          <div class="card-icon-wrapper">
            <img src="team.png" alt="Rejoindre notre équipe" class="card-icon" />
          </div>
          <div class="card-content">
            <h2>Rejoindre notre équipe</h2>
            <p>
              Vous pouvez rejoindre notre équipe et nous aider à réaliser nos projets et à transformer des vies.
            </p>
          </div>
          <a href="team" class="card-button">Rejoindre l'équipe</a>
        </div>
      </div>
      <p class="text">
        Nous tenons à exprimer notre profonde gratitude envers chacun de vous
        pour votre soutien continu envers notre cause. Votre générosité et votre
        engagement nous permettent d'accomplir notre mission et de changer des
        vies. Grâce à vous, nous pouvons offrir aux enfants orphelins l'espoir
        d'un avenir meilleur à travers l'éducation. Si vous souhaitez continuer
        à soutenir notre travail, vous pouvez faire un don en ligne ou envisager
        de devenir un partenaire de notre association. Ensemble, nous pouvons
        faire une différence significative dans la vie de ces enfants. Merci
        pour votre précieux soutien !
      </p>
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

      var link = document.getElementById("disabled");

      link.addEventListener("click", function(event) {
          event.preventDefault();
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

    // Ajouter la classe sticky quand on scroll après 50px (pour tenir compte du header)
    if (scrollPosition > 50) {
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

  </body>
</html>