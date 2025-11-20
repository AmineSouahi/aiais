<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="/css/donation.css" />
    <title>AIAIS</title>
    <style>
      * {
    padding: 0;
    margin: 0;
    box-sizing: border-box;
  }
  
  html, body {
    height: 100%;
    width: 100%;
  }
  
  body {
    font-family: "Poppins", sans-serif;
    position: relative;
    zoom: 0.8;
    margin: 0;
    padding: 0;
    width: 100%;
    overflow-x: hidden;
  }


#navbar{
  z-index: 10000;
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
  
  .header .date-time {
    color: #fff;
    font-size: 14px;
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
    z-index: 10000;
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


.hero {
  position: relative;
  display: flex;
  justify-content: center;
  align-items: center;
  flex-direction: column;
  padding: 2rem 0;
  width: 100%;
  height: 90vh;
  text-align: center;
}

.hero::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-image: url("moroccan_childrens_trust_cover.png");
  background-size: cover;
  background-position: center;
  filter: brightness(40%);
  z-index: -1;
}

.hero-text{
  max-width: 80%;
  z-index: 1;
}

.hero-text h1{
    font-size: 48px;
    font-weight: 600;
    color: #fff;
}

.hero-text p{
    font-size: 18px;
    color: #d6d6d6;
    margin-top: 1rem;
}

.container{
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
}

.container h1{
    font-size: 2rem;
    text-align: center;
    margin-bottom: 1rem;
}
.container p{
    font-size: 1rem;
    color: #6a6a6a;
    text-align: center;
}

.donation {
  display: flex;
  justify-content: center;
  align-items: center;
  /* background-color: #f0f0f0; */
  padding: 2rem;
  margin-top: 1rem;
}

.cards {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 2rem;
  max-width: 1200px;
  width: 100%;
}

.card {
  background-color: #fdfdfd;
  border-radius: 10px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  padding: 2rem;
  text-align: center;
  transition: transform 0.3s ease;
}

.card:hover {
  transform: translateY(-5px);
}

.card-icon {
  margin-bottom: 1.5rem;
}

.card-icon img {
  width: 80px;
}

.card-content h2 {
  font-size: 1.5rem;
  margin-bottom: 0.5rem;
}

.card-content p {
  font-size: 1rem;
  color: #6a6a6a;
  margin-bottom: 1.5rem;
}

.button {
  display: inline-block;
  border: solid 1px #204F01;
  color: #000000;
  text-decoration: none;
  padding: 0.8rem 1.5rem;
  border-radius: 5px;
  transition: background-color 0.3s ease;
}

.button:hover {
  background-color: #c62828;
  color: white;
  border: none;
}
/* =============== */

@media only screen and (max-width: 900px) {
    .don-container{
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .don-container .left{
        width: 100%;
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
    
    .rib-container {
      display: flex;
      flex-direction: column;
    }

    .rib-number {
      font-weight: bold;
      white-space: nowrap;
      word-break: keep-all;
      overflow-wrap: normal;
      user-select: all;
    }

    @media (max-width: 768px) {
      .rib-number {
        font-size: 0.9em;
        letter-spacing: 0.5px;
      }
    }

    @media only screen and (max-width: 900px) {
  /* Hero */
  .hero {
    height: auto;
    padding: 2rem 1rem;
  }

  .hero-text {
    max-width: 100%;
  }

  .hero-text h1 {
    font-size: 22px;
  }

  .hero-text p {
    font-size: 12px;
    line-height: 15px;
    color:#c1c1c1;
  }

  .container{
    margin-top: 4rem;
  }

  /* Donation */
  .cards {
    grid-template-columns: 1fr;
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
  </head>
  <body>
    @include('partials.navbar')
    <section>
      <div class="hero">

        <div class="hero-text">
          <h1>
            Offrez un avenir aux orphelins : Votre soutien est leur chance de
            réussite.
          </h1>
          <p>
            Chaque don que vous effectuez contribue à transformer la vie d'un
            orphelin. En soutenant notre association, vous leur offrez un
            accompagnement personnalisé, une formation adaptée et l'opportunité
            de s'intégrer pleinement dans la société. Votre générosité est le
            moteur de leur autonomie et leur permet de bâtir un avenir meilleur.
          </p>
        </div>
      </div>
    </section>
    <section class="container">
      <h1>Façons de faire un don</h1>
      <p>Choisissez la méthode de don qui vous convient le mieux et faites la différence dès aujourd'hui.</p>
      <div class="donation">
        <div class="cards">
          <div class="card">
            <div class="card-icon">
              <img src="credit-card.svg" alt="">
            </div>
            <div class="card-content">
              <h2>Don en ligne</h2>
              <p>Faites un don en ligne en toute sécurité.</p>
              <a href="donenligne" class="button">Faire un don</a>
            </div>
          </div>
          <div class="card">
            <div class="card-icon">
              <img src="download_2.svg" alt="">
            </div>
            <div class="card-content">
              <h2>Don Zakat</h2>
              <p>Votre Zakat est un acte solidaire pour soutenir les orphelins.</p>
              <a href="zakat" class="button">Faire un don</a>
            </div>
          </div>
          <div class="card">
            <div class="card-icon">
              <img src="download_1.svg" alt="">
            </div>
            <div class="card-content">
              <h2>Don par virement</h2>
              <p>Vous pouvez également effectuer un don par virement bancaire.</p>
              <a href="donvir" class="button">En savoir plus</a>
            </div>
          </div>
        </div>
      </div>
    </section>
    @include('partials.footer')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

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

    <script src="js/app.js"></script>
  </body>
</html>
