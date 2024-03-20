<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/about.css" />
    <title>Document</title>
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
 
.intro {
  margin-top: 5rem;
  padding: 0 4rem;
}
 
.intro h1 {
  font-size: 1.8rem;
  font-weight: 700;
  color: #c81813;
}
 
.intro .intro-content {
  margin-top: 3rem;
  display: flex;
}
 
.intro .intro-content img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 10px;
}
 
.intro .intro-content h1 {
  font-size: 2rem;
  font-weight: 700;
  color: black;
}
 
.intro .intro-content .intro-info p {
  margin-top: 1rem;
}
.timeline-container {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin-top: 5rem;
  height: 100vh;
  position: relative; /* Added position relative for controls positioning */
}
/* Container styles */
.word {
  margin-top: 10rem;
  display: flex;
  align-items: center;
  padding: 20px;
  /* background-color: #f9f9f9; */
  border-radius: 10px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  transition: box-shadow 0.3s ease;
}
 
.word:hover {
  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
}
 
.word img {
  flex: 0 0 80px;
  height: 40rem;
  margin-right: 20px;
  border-radius: 8px;
  transition: transform 0.3s ease;
}
 
.word-content {
  flex: 1;
  height: 100%;
}
 
.word-content h1 {
  font-size: 24px;
  font-weight: bold;
  color: #333;
  margin-bottom: 10px;
  transition: color 0.3s ease;
}
 
.word-content h1:hover {
  color: #666;
}
 
.word-content p {
  font-size: 16px;
  line-height: 1.6;
  color: #666;
  margin-bottom: 20px;
}
 
.word-content strong {
  display: block;
  margin-top: 20px;
  font-weight: bold;
  color: #333;
  transition: color 0.3s ease;
}
 
.word-content strong:hover {
  color: #666;
}
 
.word-content strong::before {
  content: "Président,";
  display: block;
  font-size: 16px;
  color: #666;
}
 
/* Responsive styles */
@media only screen and (max-width: 900px) {
  .word {
    flex-direction: column;
  }
 
  .word img {
    margin-right: 0;
    margin-bottom: 20px;
  }
 
  .word-content h1 {
    font-size: 20px;
  }
 
  .word-content p {
    font-size: 14px;
  }
}
 
.timeline-container {
  margin-top: 5rem !important;
  position: relative;
  display: flex;
  flex-direction: column;
  align-items: center;
  height: 40vh;
}
 
.timeline-container h1 {
  color: #c81813;
}
 
.timeline {
  width: 100%;
  height: 100%;
  display: flex;
  overflow-x: scroll;
  scroll-snap-type: x mandatory;
  scroll-behavior: smooth;
  -ms-overflow-style: none; /* Hide scrollbar for IE and Edge */
  scrollbar-width: none;
}
 
.timeline-item {
  flex: 0 0 100%;
  scroll-snap-align: center;
}
 
.timeline-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  height: 100%;
  padding: 20px;
  border-radius: 5px;
  text-align: center;
}
 
.timeline-content p {
  width: 80%;
  font-size: 16px;
  line-height: 1.6;
  color: #666;
}
 
.controls {
  position: absolute; /* Add this */
  top: 50%; /* Add this */
  width: 100%; /* Add this */
  display: flex; /* Add this */
  justify-content: space-between; /* Add this */
  margin-top: 20px;
}
 
.controls button {
  margin: 0 20px;
  padding: 10px 20px;
  cursor: pointer;
  border-radius: 5px;
  color: white;
  background-color: #c81813;
  border: none !important;
  font-size: 20px;
}
 
.values-section {
  margin-top: 5rem;
  display: flex;
  flex-direction: column;
  align-items: center;
}
 
.values-section h1 {
  color: #c81813;
}
 
.value-row {
  margin-top: 3rem;
  max-width: 90%;
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
}
 
.value {
  border: #333 1px solid;
  color: black;
  text-align: center;
  padding: 20px;
  border-radius: 10px;
}
 
.value p {
  margin-top: 1rem;
  font-size: 14px;
  line-height: 1.6;
}
 
.ex-container {
  margin-top: 6rem;
  display: flex;
  flex-direction: column;
  align-items: center;
  position: relative;
}
 
.ex-content {
  margin-top: 3rem;
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  gap: 5rem;
  padding: 0 2rem;
}
 
.ex-content .item {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}
 
.ex-content .item img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 10px;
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
 
  
  .intro-content {
    flex-direction: column;
    align-items: center;
  }
 
  .intro-content img {
    margin-top: 2rem;
    width: 100%;
  }
 
  .ex-content {
    grid-template-columns: repeat(2, 1fr);
  }
 
  .values-section{
    margin-top: 10rem;
  }
 
  .value-row {
    grid-template-columns: repeat(1, 1fr);
  }
 
  .timeline-content{
    margin-top: 2rem;
 
  }
 
  .timeline-content h1 {
    font-size: 20px;
  }
 
  .timeline-content p {
    font-size: 14px;
  }
 
  .controls {
    position: absolute; /* Add this */
    top: 100%; /* Add this */
    width: 100%; /* Add this */
    display: flex; /* Add this */
    justify-content: space-between; /* Add this */
    margin-top: 20px;
  }
 
  .intro{
    padding: 0 1rem;
  }
 
  .ex-content .item {
    align-items: start;
  }
 
  .word img{
    width: 100%;
  }
}
 
.test {
  height: 200vh;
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
        height: 400px;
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
        height: 400px;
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
 
    <div class="intro">
      <h1>QUI NOUS SOMMES</h1>
      <div class="intro-content">
        <div class="intro-info">
          <h1>Association Initiative Al Amal Pour L'integration Sociale</h1>
          <p>
            Fondée en 2018, s'engage à accompagner les jeunes en situation
            précaire, en particulier les anciens pensionnaires d'établissements
            de protection sociale (EPS), pour favoriser leur intégration
            socio-économique.
          </p>
          <p>
            Lorem ipsum dolor, sit amet consectetur adipisicing elit. Sapiente
            perspiciatis labore illum hic inventore placeat laudantium laborum
            possimus itaque porro?Lorem ipsum dolor sit, amet consectetur
            adipisicing elit. Quidem blanditiis dignissimos error, impedit
            officia dolorum ad in magni eius nam illum autem sequi voluptatum
            corrupti delectus dolore nostrum molestias pariatur?
          </p>
        </div>
        <img src="association.png" alt="" />
      </div>
    </div>
 
    <div class="word">
      <img src="president.jpg" alt="Portrait du Président" />
      <div class="word-content">
        <h1>Mot de Président</h1>
        <p>
          Chers membres et partenaires de l'Association Initiative Al Amal pour
          l'Intégration Sociale,
        </p>
        <p>
          En cette nouvelle année, je tiens à exprimer ma profonde gratitude
          envers chacun d'entre vous qui, depuis la création de notre
          association en 2018, a contribué à faire de l'Initiative Al Amal un
          acteur majeur dans le domaine de la protection sociale et de
          l'insertion professionnelle des jeunes issus des établissements de
          protection sociale à travers tout le royaume. Notre engagement en
          faveur de la dignité, du droit à la deuxième chance et de la
          protection sociale demeure au cœur de notre action.
        </p>
        <p>
          En tant qu'association reconnue nationalement, nous avons consolidé
          notre impact grâce à des partenariats et des conventions fructueux
          avec le secteur public et privé. L'année à venir offre de nouvelles
          opportunités pour renforcer notre mission et étendre notre influence
          positive.
        </p>
        <p>
          Ensemble, continuons à œuvrer pour offrir un avenir prometteur aux
          jeunes orphelins, en mettant l'accent sur l'insertion sociale et
          professionnelle. Je compte sur votre engagement continu et votre
          soutien indéfectible pour faire de chaque initiative une source de
          transformation positive dans la vie de ceux que nous servons.
        </p>
        <p>Avec mes salutations les plus cordiales,</p>
        <strong>Hani El Harraq</strong>
      </div>
    </div>
 
    <div class="timeline-container">
      <h1>chronologie de carriére</h1>
      <div class="timeline">
        <div class="timeline-item">
          <div class="timeline-content">
            <h1>2018</h1>
            <h2>Création</h2>
            <p>
              sous la présidence de M. Hani EL HARRAQ. L'association se consacre
              à l'accompagnement et à l'encadrement des jeunes en situation
              précaire, en particulier les pensionnaires issus des
              établissements de protection sociale (EPS).
            </p>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-content">
            <h1>2019</h1>
            <h2>Passe à l'action</h2>
            <p>
              L'association établit des actions et partenariats avec des acteurs
              publics et privés, afin de renforcer son action et d'offrir un
              soutien complet aux jeunes bénéficiaires.
            </p>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-content">
            <h1>2020</h1>
            <h2>L'évolution AL AMAL</h2>
            <p>
              Elle réussit à élargir son réseau de partenaires, à renforcer ses
              Actions d'accompagnement, et à accroître son impact sur la vie des
              jeunes en situation précaire.
            </p>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-content">
            <h1>2021</h1>
            <h2>Un nouveau projet</h2>
            <p>
              Lancement du programme "Forsa wa Taahil", ciblant différents
              profils de jeunes, notamment les orphelins bacheliers, les
              diplômés et ceux en recherche d'insertion professionnelle. Le
              programme vise à les accompagner vers l'emploi et l'autonomie
            </p>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-content">
            <h1>2022</h1>
            <h2>Situation actuelle</h2>
            <p>
              Actuellement on continuent de mettre en œuvre le programme
              d'étendre son champ d'action et de renforcer les collaborations
              pour atteindre nos objectifs d'intégration sociale et économique.
            </p>
          </div>
        </div>
      </div>
      <div class="controls">
        <button id="prev"><</button>
        <button id="next">></button>
      </div>
    </div>
 
    <div class="values-section">
      <h1>Nos Valeurs et Missions</h1>
 
      <div class="value-row">
        <div class="value">
          <h3>Solidarité</h3>
          <p>
            Notre solidarité et notre responsabilité collective renforcent notre
            capacité à créer un impact durable vers les personnes vulnérables
            pour favoriser leur intégration sociale et économique.
          </p>
        </div>
 
        <div class="value">
          <h3>Respect</h3>
          <p>
            Nous valorisons la dignité et les droits de chaque individu en les
            traitant équitablement, avec empathie et sans discrimination,
            reflétant ainsi leur valeur intrinsèque.
          </p>
        </div>
        <div class="value">
          <h3>Engagement</h3>
          <p>
            Nous visons à offrir des services de qualité, à créer des
            opportunités significatives et à assurer un suivi continu pour leur
            développement personnel et professionnel.
          </p>
        </div>
        <div class="value">
          <h3>Intégrité</h3>
          <p>
            Notre gestion efficace des ressources et l'utilisation responsable
            des fonds assurent la confiance de nos partenaires, bénéficiaires et
            donateurs.
          </p>
        </div>
        <div class="value">
          <h3>Innovation</h3>
          <p>
            Notre engagement constant dans la recherche de nouvelles stratégies
            et collaborations témoigne de notre volonté d'améliorer
            continuellement nos programmes et d'optimiser notre impact.
          </p>
        </div>
        <div class="value">
          <h3>Partenariat</h3>
          <p>
            En collaborant étroitement avec des organismes publics, des
            établissements d'enseignement supérieur, des entreprises et d'autres
            organisations.
          </p>
        </div>
      </div>
    </div>
 
    <div class="ex-container">
      <h1>Bureau exécutif</h1>
      <div class="ex-content">
        <div class="item">
          <img src="398A0027.jpg" alt="" />
          <h3>Hani El Harraq</h3>
          <p>Président</p>
        </div>
        <div class="item">
          <img src="vp.jpg" alt="" />
          <h3>MOHAMED EL BIRITI</h3>
          <p>Vice-Président</p>
        </div>
        <div class="item">
          <img src="secretary.jpg" alt="" />
          <h3>IMANE BENAMEUR</h3>
          <p>Secrétaire Général</p>
        </div>
        <div class="item">
          <img src="treasurer.jpg" alt="" />
          <h3>CHAIMAE LAQTIB</h3>
          <p>Trésorier</p>
        </div>
        <div class="item">
          <img src="vice-treasurer.jpg" alt="" />
          <h3>OMAR CHERQUAOUI</h3>
          <p>Vice Trésorier</p>
        </div>
        <div class="item">
          <img src="consultant.jpg" alt="" />
          <h3>KHADIJA LIMOUNE</h3>
          <p>Consultante</p>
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
 
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script>
      const timeline = document.querySelector(".timeline");
      const prevButton = document.getElementById("prev");
      const nextButton = document.getElementById("next");
 
      let currentIndex = 0;
      const timelineItems = document.querySelectorAll(".timeline-item");
 
      prevButton.addEventListener("click", () => {
        currentIndex =
          (currentIndex - 1 + timelineItems.length) % timelineItems.length;
        timeline.scrollLeft = timelineItems[currentIndex].offsetLeft;
      });
 
      nextButton.addEventListener("click", () => {
        currentIndex = (currentIndex + 1) % timelineItems.length;
        timeline.scrollLeft = timelineItems[currentIndex].offsetLeft;
      });
 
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