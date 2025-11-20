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
    .date-time{
        color:#fff;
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

.side-menu a {
  text-decoration: none;
  color: #333;
  font-size: 18px;
  padding: 40px 0;
}
.side-menu.show {
  left: 0;
}

    /* Modern Hero Section for News Page */
    .news-hero-section {
      position: absolute !important;
      top: 50px !important;
      left: 0 !important;
      width: 100% !important;
      height: calc(100vh - 50px) !important;
      min-height: calc(100vh - 50px) !important;
      z-index: 1;
    }

    .news-hero-background {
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

    .news-hero-background::before {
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

    .news-hero-overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: transparent;
      z-index: 1;
    }

    .news-hero-content {
      position: relative;
      z-index: 300;
      max-width: 900px;
      padding: 150px 40px 80px 40px;
      text-align: center;
      color: white;
    }

    .news-hero-title {
      font-size: 3.5rem;
      font-weight: 800;
      margin-bottom: 24px;
      line-height: 1.2;
      text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
      letter-spacing: -0.5px;
    }

    .news-hero-description {
      font-size: 1.25rem;
      line-height: 1.8;
      margin-bottom: 40px;
      opacity: 0.95;
      text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    .news-hero-spacer {
      height: calc(100vh - 50px);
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
      position: relative;
      z-index: 2;
      background-color: #f6f7fb;
      margin-top: calc(100vh - 50px);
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
      object-fit: fill;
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
        display: none;
      }
    }
    .social-icons a:nth-child(1) img{
        width: 25px;
        height: 25px;
    }
    
    /* Responsive Styles */
    @media only screen and (max-width: 900px){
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
    
      .news-hero-background {
        min-height: 70vh;
        background-attachment: fixed;
      }
      
      .news-hero-spacer {
        height: 70vh;
      }

      .news-hero-title {
        font-size: 2.5rem;
        margin-bottom: 20px;
      }

      .news-hero-description {
        font-size: 1rem;
        padding: 0 20px;
      }

      .news-hero-content {
        padding: 60px 20px;
      }

      .News {
        margin-top: 70vh;
      }

      .News .news-cards {
        grid-template-columns: 1fr;
        margin-top: 50px;
      }
      .card{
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
    <link rel="stylesheet" href="{{ asset('css/index.css')}}" />
    <title>AIAIS</title>
  </head>
  <body>
    @include('partials.navbar')
  
    <!-- Hero Section with Background Image -->
    <div class="news-hero-section">
      <div class="news-hero-background">
        <div class="news-hero-overlay"></div>
        <div class="news-hero-content">
          <h1 class="news-hero-title">News</h1>
          <p class="news-hero-description">
            Découvrez les dernières actualités et événements de l'Association Initiative Al Amal. Restez informé de nos activités, nos réalisations et nos projets pour un avenir meilleur.
          </p>
        </div>
      </div>
    </div>

    <!-- Spacer to push News section below hero -->
    <div class="news-hero-spacer"></div>

    <div class="News">
      <h1>News</h1>
      <div class="news-cards">
        @foreach($posts as $post)
          <div class="card">
            @if(!empty($post->image))
            <a href='/post/{{ $post->id }}'><img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"></a>
            @endif
            <div class="content">
              <h2>{{ $post->title }}</h2>
              @if(auth()->check() && !$post->is_published)
                <span style="display:inline-block;margin-bottom:8px;padding:4px 8px;background-color:#f39c12;color:#fff;border-radius:6px;font-size:12px;">
                  Brouillon
                </span>
              @endif
              <p>{{ Str::limit($post->description, 150) }}</p>
              <a href='/post/{{ $post->id }}'>En savoir plus</a>
            </div>
            
          </div>
        @endforeach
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



new Glide('.glide').mount()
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
