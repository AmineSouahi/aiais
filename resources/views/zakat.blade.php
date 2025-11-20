<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="/css/donation_zakat.css" />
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
  background-image: url("zakat.jpg");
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



.intro {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    padding: 2rem 0;
    height: 90vh;
}

.intro div{
    width: 70%;
    text-align: center;
}

.intro h1{
    font-size: 32px;
    font-weight: 600;
    color: #a2140f;
    margin-bottom: 1rem;
}

.intro p{
    font-size: 16px;
    color: #333;
    margin-bottom: 2rem;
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
    

    
.container{
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    width: 100%;
}

.don-container{
    margin-top: 4rem;
}
 
.don-container .left{
    background-color: #c8c8c8;
    height: 17rem;
    width: 35rem;
    padding: 2rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-content: space-around;
    border-radius: 20px;
}
 
 
.don-container .left h2{
    color: #fff;
    font-size: 24px;
    font-weight: 600;
}
 
.inp{
    display: flex;
    width: 100%;
    justify-content: space-between; 
}
 
.form-group{
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}
 
 
.form-group label{
    font-size: 14px;
    font-weight: 600;
    color: #fff;
 
}
 
input[type="text"],
input[type="number"] {
    width: 100%;
    padding: 15px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}
 


 
.submit-btn{
    margin-top: 1rem;
    /* width: 30%; */
    /* padding: 10px 20px; */
    border-radius: 20px;
    /* background-color: #c81813; */
    color: #fff;
    font-size: 14px;
    font-weight: 600;
    border: none;
    cursor: pointer;
}

#stripe-button .stripe-button-el {
    background-color: #C81813 !important;
    background-image:none;
    padding: 10px 20px;
  }
  
  #stripe-button .stripe-button-el span {
    background: #C81813 !important;
    box-shadow:none;
}

.alert-success{
  font-size: 40px;
  color:#204F01;
  font-weight: bold;
}
.don-container .right{
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    flex-direction: column;
}
 
.don-container .right .bank-details{
    display: flex;
    flex-direction: column;
    gap: 1rem;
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
  }
  .intro h1{
    font-size: 22px;
    font-weight: 600;
    color: #a2140f;
    margin-bottom: 1rem;
}
.header .date-time {
  color: white;
  font-size: 14px;
}
.intro p{
    font-size: 12px;
    color: #333;
    margin-bottom: 2rem;
}
.don-container{
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }
 
    .don-container .left{
        width: 100%;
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



    </style>
    <link rel="stylesheet" href="{{ asset('css/index.css')}}" />
  </head>
  <body>
    @include('partials.navbar')
       
  
    <section>
      <div class="hero">
        <div class="hero-text">
          <h1>
            Ensemble pour une vie meilleure pour nos jeunes : Donnez votre Zakat
            et changez des vies
          </h1>
          <p>
            Rejoignez l'Association Initiative Al Amal Pour L’Integration Social
            dans notre engagement envers une vie meilleure pour les jeunes.
            Votre Zakat contribue directement à fournir aux enfants les soins,
            l'éducation et le soutien dont ils ont besoin pour un avenir
            meilleur. Faites partie du changement en donnant votre Zakat à notre
            cause.
          </p>
        </div>
      </div>
    </section>

    <section>
      <div class="intro">
        <div>
          <h1>Qu'est-ce que la Zakat ?</h1>
          <p>
            La Zakat est un pilier fondamental de l'Islam, représentant un acte
            de purification et de solidarité. C'est le devoir des musulmans de
            partager une partie de leur richesse avec les nécessiteux,
            reconnaissant ainsi la bénédiction d'Allah dans leurs vies et
            exprimant leur engagement envers la justice sociale.
          </p>
        </div>
        <div>
          <h1>Qui bénéficie de votre Zakat ?</h1>
          <p>
            Votre Zakat est une bouée d'espoir pour les enfants orphelins et
            défavorisés que nous soutenons. Ces jeunes, confrontés à des défis
            majeurs, bénéficient directement de votre générosité. Votre Zakat
            leur offre une chance d'accéder à l'éducation, à des soins de santé
            de qualité, à un logement sûr et à un avenir prometteur.
          </p>
        </div>
        <div>
          <h1>Comment est utilisée votre Zakat ?</h1>
          <p>
            Les fonds de votre Zakat sont investis avec sagesse et compassion.
            Ils soutiennent nos programmes essentiels, tels que la fourniture de
            repas nutritifs, l'accès à l'éducation et à la formation
            professionnelle, le développement personnel et l'accompagnement pour
            une intégration sociale réussie.
          </p>
        </div>
      </div>
    </section>

    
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
