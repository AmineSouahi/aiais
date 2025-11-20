<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="/css/work.css" />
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

/* Modern Hero Section for Ce Que Nous Faisons Page */
.actions-hero-section {
  position: absolute !important;
  top: 50px !important;
  left: 0 !important;
  width: 100% !important;
  height: calc(100vh - 50px) !important;
  min-height: calc(100vh - 50px) !important;
  z-index: 1;
}

.actions-hero-background {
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

.actions-hero-background::before {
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

.actions-hero-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: transparent;
  z-index: 1;
}

.actions-hero-content {
  position: relative;
  z-index: 300;
  max-width: 900px;
  padding: 150px 40px 80px 40px;
  text-align: center;
  color: white;
}

.actions-hero-title {
  font-size: 3.5rem;
  font-weight: 800;
  margin-bottom: 24px;
  line-height: 1.2;
  text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
  letter-spacing: -0.5px;
}

.actions-hero-description {
  font-size: 1.25rem;
  line-height: 1.8;
  margin-bottom: 40px;
  opacity: 0.95;
  text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
}

.actions-hero-spacer {
  height: calc(100vh - 50px);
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
 
 
 
 
 
.sec-container{
  position: relative;
  z-index: 2;
  background-color: #f6f7fb;
  margin-top: calc(100vh - 50px);
  padding: 40px 0;
  display: flex;
  justify-content: center;
  align-items: center;
  width: 100%;
}
 
 
.intro-container{
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    width: 80%;
}
 
.intro-container > h1{
    font-size: 2rem;
    font-weight: 800;
}
 
.intro-grid{
    display: grid;
    grid-template-columns: 1fr 1fr;
    grid-template-rows: auto;
    gap: 1rem;
    margin-top: 4rem;
}
 
.grid-card1 {
    grid-column: span 2;
    background-color: #F3D435;
    color: #fff;
    padding: 2rem;
    border-radius: 10px;
}
 
.grid-card1 p, .grid-card2 p, .grid-card3 p{
    margin-top: 1rem;
    font-size: 1rem;
    line-height: 1.5;
}
 
 
.circle{
    width: 4rem;
    height: 4rem;
    border-radius: 50%;
    background-color: #F3D435;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 2rem;
    font-weight: 800;
    color: #fff;
    margin-bottom: 1rem;
}
 
.grid-card2 , .grid-card3{
    background-color: #0D56BF;
    color: #fff;
    padding: 2rem;
    border-radius: 10px;
    display: flex;
    flex-direction: column;
    align-items: center;
}
 
 
 
 
@media only screen and (max-width: 900px){
    .intro-container > h1{
        text-align: center;
    }
    .intro-grid{
        grid-template-columns: 1fr;
    }
    .grid-card1{
        grid-column: span 1;
    }
    .grid-card2, .grid-card3{
        margin-top: 2rem;
    }
}
 
 
.resultats{
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    width: 100%;
    margin-top: 5rem;
    gap: 5rem;
}
 
.resultats img{
    width: 70%;
    height: 70%;
    -webkit-user-drag: none;
}
 
 
 
.mobile-image {
    display: none;
}
 
 
.charts {
  display: flex;
  justify-content: center;
  align-items: center;
  width: 100%;
  margin-top: 5rem;
  gap: 2rem; /* Adjust the gap between the charts */
}

.chart-container {
  width: 35%; /* Adjust the width as needed */
  text-align: center;
}

.chart-container canvas {
  margin: 2rem 0;
  width: 100% !important;
  height: auto !important;
}

@media only screen and (max-width: 900px) {
  .charts {
    flex-direction: column;
  }

  .chart-container {
    width: 80%; /* Adjust the width for smaller screens */
  }
}
 
#card2, #card3{
    align-items: start;
}
.social-icons a:nth-child(1) img{
        width: 25px;
        height: 25px;
    }
 
#card3{
    background-color: #204F01;
}
 
.test{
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


/* Media query for mobile devices */
@media only screen and (max-width: 768px) {
    .actions-hero-background {
      min-height: 70vh;
      background-attachment: fixed;
    }
    
    .actions-hero-spacer {
      height: 70vh;
    }

    .actions-hero-title {
      font-size: 2.5rem;
      margin-bottom: 20px;
    }

    .actions-hero-description {
      font-size: 1rem;
      padding: 0 20px;
    }

    .actions-hero-content {
      padding: 60px 20px;
    }

    .sec-container {
      margin-top: 70vh;
    }

    .desktop-image {
        display: none; /* Hide desktop image on mobile */
    }
    .mobile-image {
        display: block; /* Display mobile image */
    }
 
    .resultats .mobile-image{
        width: 40%;
        height: 40%;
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
    <div class="actions-hero-section">
      <div class="actions-hero-background">
        <div class="actions-hero-overlay"></div>
        <div class="actions-hero-content">
          <h1 class="actions-hero-title">Ce Que Nous Faisons</h1>
          <p class="actions-hero-description">
            Découvrez nos programmes et initiatives pour l'intégration sociale et professionnelle des jeunes. Ensemble, nous construisons un avenir meilleur.
          </p>
        </div>
      </div>
    </div>

    <!-- Spacer to push content below hero -->
    <div class="actions-hero-spacer"></div>

    <div class="sec-container">
      <div class="intro-container">
        <h1>Programme Forsa Wa Taahil</h1>
        <div class="intro-grid">
          <div class="grid-card1">
            <h1>Presentation:</h1>
            <div>
              <p>
                Le programme FORSA & TAAHIL, développé par l'Association Al
                Amal, est une initiative d'intégration socio-économique de 200
                jeunes issus des orphelinats du Maroc, qui a commencé en 2021.
              </p>
              <p>
                En partenariat avec des acteurs publics et privés, l'Association
                Al Amal a lancé le programme FORSA & TAAHIL en janvier 2021
                visant l'encadrement, la formation et l'insertion sociale des
                jeunes pensionnaires et anciens pensionnaires des orphelinats.
              </p>
              <p>
                Pour atteindre l'objectif d'insertion de ces jeunes
                bénéficiaires, le programme FORSA & TÄHIL se base sur le
                renforcement de l'autonomie sociale et l'indépendance économique
                de ses bénéficiaires tout en mettant l'insertion professionnelle
                comme pilier majeur du programme.
              </p>
            </div>
          </div>
          <div class="grid-card2">
            <div class="circle">
              <img src="puzzle.svg" alt="" />
            </div>
            <h1>PROBLÉMATIQUE</h1>
            <p>
              Plusieurs jeunes orphelins âgés de 18 ans rencontraient des
              difficultés après l'abandon de l'Éducation et de la Formation
              Professionnelle, soit à se débrouiller seuls pour s'intégrer sur
              le marché du travail, s'ils possèdent déjà un diplôme,
            </p>
            <p>
              ou malheureusement, dans le cas contraire, s'ils n'ont pas de
              diplôme qui pourrait les aider à devenir des acteurs actifs dans
              la société.
            </p>
          </div>
          <div class="grid-card3">
            <div class="circle">
              <img src="target-arrow.svg" alt="" />
            </div>
            <h1>OBJECTIF</h1>
            <p>
              La contribution à l'intégration sociale et professionnelle des
              jeunes orphelins et de ceux en situation précaire au Maroc.
            </p>
            <p>
              Ce programme repose sur trois piliers essentiels : Encadrement,
              Formation, Insertion.
            </p>
          </div>
        </div>
      </div>
    </div>
 
    <!-- next section -->
 
    <div class="resultats">
      <h1>Les résultats obtenus</h1>
      <img src="desktop-image.png" alt="" class="desktop-image" />
      <img src="mobile-image.png" alt="" class="mobile-image" />
    </div>
 
    <!-- next section -->
 
    <div class="charts">
        <div class="chart-container chart-observe">
          <h1>Personnes recrutées et Personnes refusées</h1>
          <canvas id="myChart1"></canvas>
        </div>
        <div class="chart-container chart-observe">
          <h1>Répartition de notre cible</h1>
          <canvas id="myChart2"></canvas>
        </div>
      </div>
 
    <div class="sec-container">
      <div class="intro-container">
        <div class="intro-grid">
          <div class="grid-card2" id="card2">
            <h1>Niveau en baccalauréat</h1>
            <div>
              <p>
                Pour les jeunes orphelins qui ont atteint le niveau du
                baccalauréat, le programme offre un accompagnement complet
                jusqu'à l'obtention du diplôme, en mettant l'accent sur
                l'excellence académique (mention très bien).
              </p>
              <p>
                Cette catégorie se distingue par ses performances
                exceptionnelles, avec près de 90% des bénéficiaires obtenant
                leur baccalauréat avec mention bien et ils continuent leur étude
                supérieure dans des grandes écoles supérieures au Maroc, mais
                ils couvrent juste 10% de nos dossiers.
              </p>
              <p>
                Le programme couvre l'intégralité des coûts liés à leur
                éducation (cours du soir, transport...)
              </p>
            </div>
            <p>
              ou malheureusement, dans le cas contraire, s'ils n'ont pas de
              diplôme qui pourrait les aider à devenir des acteurs actifs dans
              la société.
            </p>
          </div>
          <div class="grid-card3" id="card3">
            <h1>Niveau Diplômé</h1>
            <div>
              <p>
                Les jeunes orphelins diplômés bénéficient d'un soutien pour
                trouver un emploi à travers nos partenaires dans divers secteurs
                d'activité tels que la grande distribution, le commerce, la
                santé, l'hospitalisation, le sport, et bien d'autres.
              </p>
              <p>Cette catégorie représente environ 15% des bénéficiaires.</p>
              <p>
                Le programme prend en charge l'ensemble des frais, y compris le
                transport, le logement, et même la nourriture, pour garantir
                leur stabilité financière pendant cette transition cruciale.
              </p>
            </div>
          </div>
          <div class="grid-card1" id="card1">
            <h1>
              Niveau Sans Bac, Diplôme ou Emploi (Situation Très Difficile)
            </h1>
            <div>
              <p>
                Cette catégorie des orphelins, la plus vaste avec environ 75%
                des bénéficiaires, regroupe des jeunes en situation précaire,
                sans baccalauréat, diplôme ou emploi. Le programme leur offre
                une formation à très court terme, aboutissant à l'obtention d'un
                diplôme ou d'un certificat qui facilite leur insertion sur le
                marché du travail. Il assure également un accompagnement
                psychologique essentiel. Tout au long de ce processus, les
                jeunes reçoivent un soutien complet, couvrant les frais de
                nourriture, de transport et de logement, jusqu'à ce qu'ils
                atteignent une situation stable et confortable.
              </p>
            </div>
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
 
 
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
    <script>
      function createChart1() {
  const xValues1 = [2018, 2019, 2020, 2021, 2022];

  new Chart("myChart1", {
    type: "line",
    data: {
      labels: xValues1,
      datasets: [
        {
          label: "Personnes recrutées",
          data: [10, 39, 35, 50, 80],
          borderColor: "#0D56BF",
          fill: false,
        },
        {
          label: "Personnes refusées",
          data: [18, 24, 22, 20, 22],
          borderColor: "#F3D435",
          fill: false,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      legend: {
        display: false,
      },
      tooltips: {
        callbacks: {
          title: function (tooltipItem, data) {
            const datasetIndex = tooltipItem[0].datasetIndex;
            const datasetLabel = data.datasets[datasetIndex].label;
            const color = data.datasets[datasetIndex].borderColor;
            return `${datasetLabel} (${color})`;
          },
          label: function (tooltipItem, data) {
            const value = tooltipItem.yLabel;
            return `Value: ${value}`;
          },
        },
      },
    },
  });
}

function createChart2() {
  const xValues2 = [
    "Niveau Sans Bac, Diplôme ou Emploi (Situation Très Difficile)",
    "Niveau en baccalauréat",
    "Niveau Diplômé",
  ];
  const yValues = [75, 10, 15];
  const barColors = ["#F3D435", "#0D56BF", "#008800"];

  new Chart("myChart2", {
    type: "pie",
    data: {
      labels: xValues2,
      datasets: [
        {
          backgroundColor: barColors,
          data: yValues,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      title: {
        display: true,
        text: "Répartition de notre cible",
      },
    },
  });
}

// Intersection Observer to trigger chart animations
const observer = new IntersectionObserver((entries, observer) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const chartId = entry.target.querySelector('canvas').id;
      if (chartId === 'myChart1') {
        createChart1();
      } else if (chartId === 'myChart2') {
        createChart2();
      }
      observer.unobserve(entry.target);
    }
  });
}, { threshold: 0.5 });

document.querySelectorAll('.chart-observe').forEach(chart => {
  observer.observe(chart);
});
    </script>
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
 
 
 document.querySelector('.hamburger-menu').addEventListener('click', function() {
     this.classList.toggle('active');
   });
 
 new Glide('.glide').mount()
 </script>
 
 <script>
  function updateTime() {
    const dateElement = document.getElementById('date');
    const timeElement = document.getElementById('time');
    const now = new Date();

    // Format the date as 'Day, Month Date, Year'
    const dateOptions = { 
      weekday: 'long', 
      year: 'numeric', 
      month: 'long', 
      day: 'numeric' 
    };
    dateElement.textContent = now.toLocaleDateString(undefined, dateOptions);

    // Format the time as 'HH:MM:SS AM/PM'
    const timeOptions = {
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit',
      hour12: true
    };
    timeElement.textContent = now.toLocaleTimeString(undefined, timeOptions);
  }

  // Update every second
  setInterval(updateTime, 1000);
  // Initial call to display the date and time immediately
  updateTime();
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