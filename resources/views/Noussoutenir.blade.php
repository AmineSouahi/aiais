<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>association al amal</title>
  <link rel="icon" type="image/x-icon" href="/410911147_337654015684335_287555602970584103_n (2).jpg">
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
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
    border: 1px solid #204F01;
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
 
  .side-menu a{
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

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes loading {
            0%, 80%, 100% {
                transform: scale(0);
            }
            40% {
                transform: scale(1);
            }
        }
        .card-container {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .card {
      width: 300px;
      height: 200px;
      perspective: 1000px;
      margin: 0 30px; /* Adjust this margin for space between cards */
    }

    .card-inner {
      width: 100%;
      height: 100%;
      position: relative;
      transform-style: preserve-3d;
      transition: transform 0.999s;
    }

    .card:hover .card-inner {
      transform: rotateY(180deg);
    }

    .card-front,
    .card-back {
      position: absolute;
      width: 100%;
      height: 100%;
      backface-visibility: hidden;
    }

    .card-front {
      background-color: #0044ff;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column; /* Added */
      border: 10px solid #0044ff;
      border-radius: 10px;
      font-size: 24px;
      transform: rotateY(0deg);
    }

    .card-front img {
      margin-top: 20px; /* Adjust as needed */
      max-width: 40%; /* Adjust as needed */
      height: auto;
      margin-bottom: 10px; /* Added to separate image and text */
    }

    .card-back {
      background-color: #008800;
      color: #fff;
      display: flex;
      align-items: center;
      border: 10px solid #008800;
      border-radius: 10px;
      justify-content: center;
      font-size: 18px; /* Adjust text size if needed */
      text-align: center; /* Center align text */
      padding: 10px; /* Added padding for better readability */
      transform: rotateY(180deg);
    }
    .last-paragraph {
    margin-top: 50px; /* Adjust margin as needed */
    font-size: 20px; /* Adjust font size as needed */
    color: #555; /* Adjust text color as needed */
    animation: fadeInUp 1s ease-out; /* Add fade in animation */
    max-width: 80%;
      margin: 10%;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px); /* Move paragraph 20px down */
    }
    to {
        opacity: 1;
        transform: translateY(0); /* Move paragraph back to its original position */
    }
}
</style>
</head>
<body>
  <div class="header" id="navbar">
    <div class="social-icons">
      <a href="https://mail.google.com/mail/?view=cm&fs=1&to=contact.aiais@gmail.com" target="_blank">
        <img src="email.svg" alt="" srcset="" /></a>
      <a href="https://web.facebook.com/Hani.elharraq" target="_blank"><img src="facebook.svg" alt="" srcset="" /></a>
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
      <a href="/quiNousSomme">Qui nous sommes</a>
      <a href="/Cequenousfaisons">Ce que nous faisons</a>
      <a href="/Noussoutenir">Nous soutenir</a>
      <a href="/post">News</a>
    </div>

    <div class="nav-buttons">
      <div class="first-button">
        <a href="/donation" class="donate">FAIRE UN DON</a>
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
  </div>
 
  <h2 style="margin-top:200px;margin-left:30%;color:#008800">Ce que vous pouvez faire pour nous soutenir:</h2>
  <div class="card-container">
    
    <a href="/donation" class="card">
      <div class="card-inner">
        <div class="card-front">
          <img src="360_F_163915196_rpszYhZQ3iGWlh32rxFIEQs3iTROCmKu-removebg-preview.png" alt="Card Image">
          <p>faire un don</p>
        </div>
        <div class="card-back">
          <p>Aidez-nous à offrir un avenir meilleur aux enfants orphelins en leur donnant accès à l'éducation.
          Votre don fait une réelle différence dans leur vie.
          Ensemble, transformons des vies et construisons un avenir prometteur.</p>
        </div>
      </div>
    </a>
    <a href="/partenair" class="card">
      <div class="card-inner">
        <div class="card-front">
          <img src="handshake-hands-partnership-icon-vector-logo-design-black-symbol-isolated-on-white-background-vector-eps-10-2BYJTXY-removebg-preview.png" alt="Card Image">
          <p>devenir à partenaire </p>
        </div>
        <div class="card-back">
          <p>Rejoignez-nous pour offrir une éducation aux enfants orphelins. Votre partenariat renforcera notre impact et façonnera un avenir prometteur pour eux. Ensemble, changeons des vies.</p>
        </div>
      </div>
    </a>
    <a href="/bénévolat" class="card">
      <div class="card-inner">
        <div class="card-front">
          <img src="108894500-charity-volunteer-collaboration-heart-love-hands-icon-logo-removebg-preview.png" alt="Card Image">
          <p>Devenir bénévole</p>
        </div>
        <div class="card-back">
          <p>Rejoignez-nous en tant que volontaire pour aider les enfants orphelins à réaliser leur plein potentiel. Votre engagement renforcera notre impact et créera un environnement positif pour ces jeunes. Ensemble, faisons une différence dans leur vie.</p>
        </div>
      </div>
    </a>
    <a href="/team#container2" class="card">
      <div class="card-inner">
        <div class="card-front">
          <img src="download-removebg-preview (7).png" alt="Card Image">
          <p>rejoins notre équipe</p>
        </div>
        <div class="card-back">
          <p>Rejoignez notre équipe pour aider les enfants orphelins à réaliser leur potentiel. Votre implication renforcera notre travail crucial pour ces jeunes. Ensemble, faisons une différence significative dans leur vie.</p>
        </div>
      </div>
    </a>

    <!-- Add more cards as needed -->
  </div>
<p class="last-paragraph">Nous tenons à exprimer notre profonde gratitude envers chacun de vous pour votre soutien continu envers notre cause. Votre générosité et votre engagement nous permettent d'accomplir notre mission et de changer des vies. Grâce à vous, nous pouvons offrir aux enfants orphelins l'espoir d'un avenir meilleur à travers l'éducation. Si vous souhaitez continuer à soutenir notre travail, vous pouvez faire un don en ligne ou envisager de devenir un partenaire de notre association. Ensemble, nous pouvons faire une différence significative dans la vie de ces enfants. Merci pour votre précieux soutien !</p>
<div class="footer">
  <div class="footer-container">
    <div class="info">
      <h1>Contact</h1>
      <ul>
        <li>
          <a href="https://www.google.com/maps/place/Association+initiative+al+amal+pour+l%E2%80%99int%C3%A9gration+sociale/@33.5803527,-7.6402854,17z/data=!3m1!4b1!4m6!3m5!1s0xda7d3004054250b:0x2953bda3c7954307!8m2!3d33.5803483!4d-7.6377105!16s%2Fg%2F11vqsc8g4d?entry=ttu" target="_blank"
            >Adresse:45 Bd Bir Anzarane <br> 1er étage N°1 Maarif Casablanca</a
          >
        <li>
          <a href="#"
            >Telephone: 06 38 01 49 69</a
          ><li>
            <a href="#"
              >Telephone: 06 14 12 84 81</a
            >
        <li>
          <a href="#"
            >Phone: 05 26 62 26 26</a
          >
        </li>
        <li>

          <a href="https://mail.google.com/mail/?view=cm&fs=1&to=contact.aiais@gmail.com" target="_blank"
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
          <a href="#"
            >Linkedin</a
          >
        <li>
          <a href="#"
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
  
  <script type="text/javascript" src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
      <script>
  window.onscroll = function() {
      const navbar = document.getElementById('navbar');
      const headerHeight = document.querySelector('.header').offsetHeight;
  
      if (window.pageYOffset >= headerHeight) {
        navbar.classList.add('sticky');
      } else {
        navbar.classList.remove('sticky');
      }
    };
   // Initialize the sliders
   $(document).ready(function () {
          // Use the 'autoplay' option to make the sliders move automatically
          $('.partners').slick({
              slidesToShow: 1,
              slidesToScroll: 1,
              centerMode: true,
              centerPadding: '250px',
              autoplay: true, // Enable autoplay
              autoplaySpeed: 5000, // Set autoplay speed to 5000 milliseconds (5 seconds)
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
  