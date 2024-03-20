<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"
    />
    <link rel="stylesheet" href="{{ asset('css/index.css')}}" />
    <style>* {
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
    /* Hero Section */
    .hero-section {
      position: relative;
    }
    
    /* Carousel */
    .owl-carousel {
      position: relative;
      height: 100%;
    }
    
    .owl-carousel .item {
      height: 100%;
    }
    
    .owl-carousel .item img {
      height: 600px;
      width: 100%;
      object-fit: cover;
    }
    
    .carousel-caption {
      position: absolute;
      bottom: 0; /* Position the caption at the bottom */
      left: 0;
      width: 100%; /* Make the caption span the full width */
      color: #fff;
      background-color: #a2140f;
      padding: 20px; /* Add padding for spacing */
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    
    .carousel-caption h3 {
      font-size: 24px;
      margin-bottom: 10px;
    }
    
    .carousel-caption p {
      font-size: 16px;
    }
    
    .more-button {
      border: 1px solid white;
      padding: 10px 20px;
      border-radius: 40px;
    }
    
    .more-button a {
      text-decoration: none;
      color: white;
    }
    

    .owl-nav {
      position: absolute;
      top: 30%;
      width: 100%;
      transform: translateY(-50%);
    }
    
    .owl-carousel .owl-nav button.owl-prev,
    .owl-carousel .owl-nav button.owl-next {
      z-index: 1;
      width: 50px;
      height: 50px;
      background-color: rgba(0, 0, 0, 0.5);
      color: white;
      border-radius: 50%;
      position: absolute;
      top: 50%;
    }
    
    .owl-nav button span {
      font-size: 30px;
      height: 100%;
      display: block;
      width: 100%;
    }
    .owl-carousel .owl-nav button.owl-prev {
      left: 10px;
    }
    .owl-carousel .owl-nav button.owl-next {
      right: 10px;
    }
    .owl-carousel .owl-nav {
      margin: 0;
    }
    .btn-wrap {
      text-align: center;
      width: 100%;
    }
    button {
      background-color: #ddd;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      margin: 10px;
      font-size: 18px;
      font-weight: 600;
      transition: all 0.5s;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
    }
    .owl-theme .owl-nav .disabled,
    button.disabled {
      opacity: 0.6;
    }
    
    /* News Section */
    .News {
      height: auto;
      display: flex;
      flex-direction: column;
      padding: 0 10px;
    }
    
    .News h1 {
      font-size: 24px;
      font-weight: bold;
      margin: 10px 0 0 10px;
      padding: 0 10px;
      border-left: 5px solid #204f01;
    }
    
    .News .news-cards {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      padding-top: 10px;
    }
    
    .news-cards .card {
      background-color: #f5f5f5;
      padding: 10px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      transition: all 0.5s;
    }
    
    .news-cards .card img {
      width: 100%;
      height: 300px;
      border-radius: 10px;
      object-fit: cover;
    }
    
    .card .content {
      padding: 10px;
    }
    
    .card .content h2 {
      font-size: 16px;
      margin: 10px 0;
    }
    
    .card .content p {
      font-size: 12px;
      margin: 20px 0;
      color: #3d3d3d;
    }
    
    .card .content a {
      margin: 10px 0;
      text-decoration: none;
      border: 1px solid #204f01;
      color: #204f01;
      padding: 10px 20px;
      border-radius: 10px;
      font-size: 14px;
      font-weight: bold;
    }
    
    .News .load {
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 20px 0;
    }
    
    .News .load a {
      color: #333;
    }
    
    /* About Section */
    /* About Section */
    
    .shrt-about {
      height: auto;
      padding: 20px 0 0 10px;
    }
    
    .shrt-about h1 {
      font-size: 20px;
      font-weight: bold;
      padding: 0 10px;
      border-left: 5px solid #204f01;
    }
    
    .about-container {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
      padding-top: 30px;
    }
    
    
    .about-container .about-content {
      display: flex;
      flex-direction: column;
      justify-content: center;
      gap: 20px;
    }
    
    .about-container .about-content h2 {
      font-size: 24px;
      font-weight: bold;
    }
    
    .about-container .about-content p {
      font-size: 14px;
      color: #3d3d3d;
    }
    
    .about-container .about-content a {
      text-decoration: none;
      color: white;
      font-size: 14px;
      background-color: #a2140f;
      padding: 10px 20px;
      border-radius: 10px;
      width: 120px;
    }
    
    /* Mobile view */
    @media only screen and (max-width: 900px) {
      .shrt-about{
        width: auto;
      }
      .about-container {
        grid-template-columns: 1fr;
        width: 100%;
      }
    
      .shrt-about h1 {
        font-size: 18px;
      }
    
      .about-container img{
        width: 100%;
      }
      .about-container .about-content h2 {
        font-size: 20px;
      }
    
      .about-container .about-content p {
        font-size: 12px;
      }
    
      .about-container .about-content a {
        font-size: 12px;
        width: 110px;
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
    
    
    /* Responsive Styles */
    @media only screen and (max-width: 900px) {
      .hero-section {
        height: 6500px;
      }
    
      .carousel-caption h3 {
        font-size: 18px;
      }
    
      .carousel-caption p {
        font-size: 14px;
      }
    
      .owl-prev,
      .owl-next {
        display: none;
      }
    }
    
    
    /* Responsive Styles */
    @media only screen and (max-width: 900px) {
      .hero-section {
        height: 650px;
      }
    
      .carousel-caption h3 {
        font-size: 18px;
      }
    
      .carousel-caption p {
        font-size: 14px;
      }
    
      .owl-prev,
      .owl-next {
        font-size: 30px !important;
        padding: 5px 15px !important;
      }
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
  
 
    
    
      .carousel-caption{
        display: flex;
        flex-direction: column;
        align-items: start;
      }
      .more-button{
        padding: 5px 15px;
        margin-top: 10px;
      }
    
      .owl-nav{
        display: none;
      }
    
      .owl-prev,
      .owl-next {
        display: none;
      }
      .card {
        display: none;
      }
    
      .News .news-cards {
        grid-template-columns: 1fr;
        margin-top: 200px;
      }
      .card:nth-child(-n+3) {
        display: block;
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
</style>    
    
    <title>Association</title>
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
      <a href="/partenair">partenaire</a>
    </div>
    

    <!-- Hero Section with Carousel -->
    <div class="hero-section">
      <div class="owl-carousel owl-theme">
        <div class="item">
          <img src="meeting.jpg" alt="Slide 1" />
          <div class="carousel-caption">
            <p>
              Une réunion de travail avec Mme Awatef Hiar, Ministre de la
              Solidarité, de l'Inclusion sociale et de la Famille.
            </p>
            <div class="more-button">
              <a href="#" class="more">Show More</a>
            </div>
          </div>
        </div>
        <div class="item">
          <img src="8mars.JPG" alt="Slide 2" />
          <div class="carousel-caption">
            <p>
              célébration de la journée internationale de  la femme le 8 mars
            </p>
            <div class="more-button">
              <a href="#" class="more">Show More</a>
            </div>
          </div>
        </div>
        <div class="item">
          <img src="ofppt.jpg" alt="Slide 3" />
          <div class="carousel-caption">
            <p>
              Forsa w Taahil, et l'ofppt. 
              Une collaboration prometteuse qui ouvre de nouvelles opportunités d'apprentissage et de développement professionnel.
            </p>
            <div class="more-button">
              <a href="#" class="more">Show More</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="News">
      <h1>News</h1>
      <div class="news-cards">
        @foreach($posts->take(-6) as $post)
          <div class="card">
            <img src="{{ asset('/storage/' . $post->image) }}" alt="{{ $post->title }}">
            <div class="content">
              <h2>{{ $post->title }}</h2>
              <p>{{ Str::limit($post->description, 150) }}</p>
              <a href='/post/{{ $post->id }}'>En savoir plus</a>
            </div>
            
          </div>
        @endforeach
      </div>
      <div class="load">
        <a href="/post">Load More</a>
      </div>
    </div>

    <div class="shrt-about">
      <h1>QUI NOUS SOMMES</h1>

      <div class="about-container">
        <img src="association.png" alt="" />
        <div class="about-content">
          <h2>Association Initiative Al Amal Pour L'integration Sociale</h2>
          <p>
            Fondée en 2018, s'engage à accompagner les jeunes en situation
            précaire, en particulier les anciens pensionnaires d'établissements
            de protection sociale (EPS), pour favoriser leur intégration
            socio-économique.
          </p>
          <a href="/quiNousSomme">Learn More</a>
        </div>
      </div>
    </div>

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
    <!-- <div class="test"></div> -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="welcome.js"></script>
    <script>
      $(document).ready(function () {
        $(".owl-carousel").owlCarousel({
          loop: true,
          autoplay: true,
          autoplayTimeout: 10000,
          margin: 10,
          nav: true,
          responsive: {
            0: {
              items: 1,
            },
            600: {
              items: 1,
            },
            1000: {
              items: 1,
            },
          },
        });
      });
      
    </script>
<script>
  $(document).ready(function () {
    $(".owl-carousel").owlCarousel({
      loop: true,
      autoplay: true,
      autoplayTimeout: 10000,
      margin: 10,
      nav: true,
      responsive: {
        0: { items: 1 },
        600: { items: 1 },
        1000: { items: 1 },
      },
    });
    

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
