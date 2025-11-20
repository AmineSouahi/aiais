<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"
    />
    <link rel="stylesheet" href="css/about.css" />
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
      .social-icons a:nth-child(1) img{
              width: 25px;
              height: 25px;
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
       
      .head-text {
        text-align: center;
        margin-top: 40px;
        margin-bottom: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
      }

      .head-text h1
      {
        font-size: 36px;
      }
      
      .head-text p{
          margin-top: 20px;
          max-width: 700px;
          color:#313131;
          line-height: 26px;
      }

      .team-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
        justify-items: center;
      }

      .card {
        position: relative;
        width: 200px;
        height: 250px;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
      }

      .card:hover {
        transform: translateY(-10px);
      }

      .profile-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
      }

      .card:hover .profile-img {
        transform: scale(1.1);
      }

      .card-info {
        position: absolute;
        bottom: 10px;
        width: 90%;
        background: rgba(255, 255, 255, 0.9);
        padding: 10px 0;
        border-radius: 8px;
        margin: 0 auto;
        left: 50%;
        transform: translateX(-50%);
        text-align: center;
      }

      .name {
        font-weight: bold;
        font-size: 1.1em;
      }

      .title {
        font-size: 0.9em;
        margin-top: 5px;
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
        .team-container {
          grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
          padding: 10px;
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
      
      @media only screen and (max-width: 900px) {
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
      <div class="head-text">
        <h1>
          Apprenez à Connaître Notre Équipe
        </h1>
        <p>
          À l'Association Initiative Al Amal, notre équipe s'engage à intégrer chaque personne dans la société avec passion et espoir. Découvrez nos talents unis pour un avenir solidaire.
        </p>
      </div>
      
      <div class="team-container">
          
        
        
        <div class="card">
          <img src="/hiba.jpg" alt="Hiba EL Hariri" class="profile-img" />
          <div class="card-info">
            <div class="name">Hiba EL Hariri</div>
            <div class="title">Psychologue</div>
          </div>
        </div>
  
        <div class="card">
          <img
            src="/kaoutar.jpg"
            alt="Kaoutar Zehdi"
            class="profile-img"
          />
          <div class="card-info">
            <div class="name">Kaoutar Zehdi</div>
            <div class="title">Assistante de Direction</div>
          </div>
        </div>
  
        <div class="card">
          <img
            src="/chaimae.jpg"
            alt="Chaimae Laqtib"
            class="profile-img"
          />
          <div class="card-info">
            <div class="name">Chaimae Laqtib</div>
            <div class="title">Responsable de Formation</div>
          </div>
        </div>
        
        <div class="card">
          <img src="/hind.jpeg" alt="Hind Echarqui" class="profile-img" />
          <div class="card-info">
            <div class="name">Hind Echarqui</div>
            <div class="title">Comptable Financier</div>
          </div>
        </div>
  
        <div class="card">
          <img src="/lahcen.jpg" alt="Lahcen Ahraoune" class="profile-img" />
          <div class="card-info">
            <div class="name">Lahcen Ahraouane</div>
            <div class="title">Responsable IT</div>
          </div>
        </div>
  
        <div class="card">
          <img
            src="/mohamed.jpg"
            alt="Mohamed Fassih"
            class="profile-img"
          />
          <div class="card-info">
            <div class="name">Mohamed Fassih</div>
            <div class="title">Assistant Social</div>
          </div>
        </div>
  
        <div class="card">
          <img
            src="/naaima.jpg"
            alt="Naaima El hani"
            class="profile-img"
          />
          <div class="card-info">
            <div class="name">Naaima El hani</div>
            <div class="title">Responsable d'hygiène</div>
          </div>
        </div>
      </div>
  </section>
        
      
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
 
    <script>
      document.querySelector('.hamburger-menu').addEventListener('click', function() {
        document.querySelector('.side-menu').classList.toggle('show');
      });

      function updateTime() {
        const dateElement = document.getElementById('date');
        const timeElement = document.getElementById('time');
        const now = new Date();
        dateElement.textContent = now.toLocaleDateString(undefined, 
          { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
        timeElement.textContent = now.toLocaleTimeString(undefined, 
          { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
      }

      setInterval(updateTime, 1000);
      updateTime();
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
  </body>
</html>