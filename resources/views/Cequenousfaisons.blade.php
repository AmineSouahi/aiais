<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <link rel="icon" type="image/x-icon" href="/logo.png">
  <title>association al amal</title>
  <link rel="icon" type="image/x-icon" href="/410911147_337654015684335_287555602970584103_n (2).jpg">
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
    <script>
      // Function to start the circle animation
      function startCircleAnimation() {
        const circles = document.querySelectorAll('.circle-numbers');
        circles.forEach(circle => {
          const targetNumber = parseInt(circle.textContent);
          let currentNumber = 0;
          const interval = setInterval(() => {
            circle.textContent = currentNumber + "%";
            if (currentNumber >= targetNumber) {
              clearInterval(interval);
            } else {
              currentNumber++;
            }
          }, 20); // Adjust speed here
        });
      }
    
      // Function to start the Chart.js animation
      function startChartAnimation() {
        const chart = document.getElementById('myChart');
        // Initialize your Chart.js code here
        // Replace the placeholder data with your actual data and options
      }
    
      // Initialize Intersection Observer to trigger animations when sections come into view
      const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const section = entry.target;
            if (section.classList.contains('dashboard')) {
              startCircleAnimation();
              observer.unobserve(section);
            }
            if (section.classList.contains('values-section')) {
              startChartAnimation();
              observer.unobserve(section);
            }
          }
        });
      });
    
      // Observe the sections
      const circlesSection = document.querySelector('.dashboard');
      const chartSection = document.querySelector('.values-section');
      observer.observe(circlesSection);
      observer.observe(chartSection);
    </script>
    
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

.info-card {
    display: flex;
    border: none;
    padding: 10px;
    background-color: #d5d5d5;
}

.info-card img {
    max-width: 50%;
}

.text-content {
    padding-left: 20px;
}
.values-section {
  /* margin-top: 50px; */
  padding: 20px;
  background-color: #d5d5d5;
  text-align: center;
  animation: fadeIn 1s ease-in-out;
}

.centered {
  text-align: center;
}

.value-row {
  display: flex;
  justify-content: space-around;
  flex-wrap: wrap;
}

.value {
  width: 45%; /* Adjust the width as needed */
  margin-bottom: 30px;
  opacity: 0;
  animation: fadeIn 1s ease-in-out forwards;
  animation-delay: 1.5s; /* Add a delay for a staggered effect */
}
@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

.value h3 {
  color: #ff6600; /* Choose a color that matches your design */
}

.value p {
  margin-top: 10px;
}
.dashboard {
    display: flex;
    flex-direction: row; /* Display circles in a row */
    justify-content: center; /* Center the circles horizontally */
    align-items: flex-end; /* Align the circles at the bottom */
    margin-top: 50px;
  }

  .circle-container {
    position: relative;
    margin: 1em;
  }

  svg {
    width: 114px;
    height: 114px;
  }

  .bg {
    fill: none;
    stroke-width: 10px;
    stroke: #d5d5d5;
  }

  [class^="meter-"] {
    fill: none;
    stroke-width: 10px;
    stroke-linecap: round;
    transform: rotate(-90deg);
    transform-origin: 50% 50%;
  }

  .meter-1 {
    stroke-dasharray: 360;
    stroke-dashoffset: 70;
    stroke: #ffffff;
    stroke: #0044ff;
    animation: progress-1 1s ease-out;
  }

  .meter-2 {
    stroke: #ffffff;
    stroke: #0044ff;
    stroke-dasharray: 360;
    stroke-dashoffset: 0;
    animation: progress-2 .75s ease-out;
  }

  .meter-3 {
    stroke: #ffffff;
    stroke: #0044ff;
    stroke-dasharray: 360;
    stroke-dashoffset: 150;
    animation: progress-3 .5s ease-out;
  }

  .meter-4 {
    stroke: #ffffff;
    stroke: #0044ff;
    stroke-dasharray: 360;
    stroke-dashoffset: 80;
    animation: progress-4 .7s ease-out;
  }

  @keyframes progress-1 {
    from {
      stroke-dashoffset: 360;
    }

    to {
      stroke-dashoffset: 342;
    }
  }

  @keyframes progress-2 {
    from {
      stroke-dashoffset: 360;
    }

    to {
      stroke-dashoffset: 360;
    }
  }

  @keyframes progress-3 {
    from {
      stroke-dashoffset: 360;
    }

    to {
      stroke-dashoffset: 234;
    }
  }

  @keyframes progress-4 {
    from {
      stroke-dashoffset: 360;
    }

    to {
      stroke-dashoffset: 288;
    }
  }

  .circle-text {
    position: absolute;
    text-align: center;
    width: 100%;
    bottom: -3.5em; /* Adjust this value for vertical alignment */
    left: 0;
    margin-top: 50px;
    padding: 0;
  }
  .circle-numbers {
    position: absolute;
    text-align: center;
    width: 100%;
    bottom: 2em; /* Adjust this value for vertical alignment */
    left: 0;
    padding: 0;
  }
  .title-container {
    text-align: center;
    margin-top: 50px;/* Adjust as needed */
    color: #0044ff;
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
  <div class="info-card">
    <img src="forsawataahil.jpg" alt="People working together" style="border-radius: 0 0 0 222px ">
    <div class="text-content">
        <h2 style="color:#0044ff">programme Forsa Wa Taahil</h2>
        <h3 style="color:#ff6600">presentation:</h3>
        <p style="font-size:23px">Le programme FORSA & TAAHIL, développé par l'Association Al Amal, est une initiative d'intégration socio-économique de 200 jeunes issus des orphelinats du Maroc, qui a commencé en 2021.
          En partenariat avec des acteurs publics et privés, l'Association Al Amal a lancé le programme FORSA & TAAHIL 
          en janvier 2021 visant l'encadrement, la formation et l'insertion sociale des jeunes pensionnaires et anciens Pensionnaires des orphelinats.
          Pour atteindre l'objectif d'insertion de ces jeunes bénéficiaires, le programme FORSA & TÄHIL se base sur le renforcement de l'autonomie sociale et l'indépendance économique de ses bénéficiaires tout en mettant l'insertion professionnelle comme pilier majeur du programme.
          
            </p>
    </div>
</div>
<div class="values-section" style=''>
  

  <div class="value-row">
    <div class="value">
      <h3>PROBLÉMATIQUE</h3>
      <p style="font-size:23px">Plusieurs jeunes orphelins âgées de 18ans trouvaient des difficultés après l'abandance de l'EPS, de leurs trouver seul (e) soit à s'intégrer dans le marché d'emploi, s'ils ont déjà un diplôme où malheureusement dans le cas échéant non pas un diplôme qui vont leurs aider à être des acteurs actifs dans la société.
      </p>
    </div>

    <div class="value">
      <h3>OBJECTIF</h3>
      <p style="font-size:23px">La contribution à l'intégration sociale et professionnelle des jeunes orphelins et de ceux en situation précaire au Maroc. 
        Ce programme repose sur trois piliers essentiels, Encadrement, Formation, Insertion.
        </p>
    </div>
  </div>
</div>
</div>
<div class="title-container">
  <h2>Les résultats obtenus :</h2>
</div>
<div class="dashboard">
  
  <div class="circle-container">
    <svg>
      <circle class="bg" cx="57" cy="57" r="52" />
      <circle class="meter-1" cx="57" cy="57" r="52" />
    </svg>
    <p class="circle-text">Taux de Réussite</p>
    <p class="circle-numbers">95%</p>
  </div>

  <div class="circle-container">
    <svg>
      <circle class="bg" cx="57" cy="57" r="52" />
      <circle class="meter-2" cx="57" cy="57" r="52" />
    </svg>
    <p class="circle-text">Taux de Coopération</p>
	<p class="circle-numbers">100%</p>
  </div>

  <div class="circle-container">
    <svg>
      <circle class="bg" cx="57" cy="57" r="52" />
      <circle class="meter-3" cx="57" cy="57" r="52" />
    </svg>
    <p class="circle-text">Taux d'Employabilité</p>
<p class="circle-numbers">65%</p>
  </div>

  <div class="circle-container">
    <svg>
      <circle class="bg" cx="57" cy="57" r="52" />
      <circle class="meter-4" cx="57" cy="57" r="52" />
    </svg>
    <p class="circle-text">Taux de Soutien Psychologique</p>
<p class="circle-numbers">80%</p>
  </div>
</div>
<script>
  const numbers = document.querySelectorAll('.circle-numbers');
  
  numbers.forEach(number => {
    const targetNumber = parseInt(number.textContent);
    let currentNumber = 0;
    const interval = setInterval(() => {
      number.textContent = currentNumber + "%";
      if (currentNumber >= targetNumber) {
        clearInterval(interval);
      } else {
        currentNumber++;
      }
    }, 20); // Adjust speed here
  });
</script>
<h2 style="margin-top:100px;margin-bottom:20px;margin-left:33%;"> <span style="color:#ff6600">Personnes recrcutés </span> et <span style="color:#0044ff">Personnes refusés </span>:</h2>
<canvas id="myChart1" style="width:100%;max-width:600px;margin-left:280px;"></canvas>

<script>
  const xValues1 = [2018, 2019, 2020, 2021, 2022]; // Unique variable name

  new Chart("myChart1", {
      type: "line",
      data: {
          labels: xValues1, // Updated variable name
          datasets: [{
              label: 'Personnes recrutées',
              data: [10, 39, 35, 50, 80],
              borderColor: "#ff6600",
              fill: false
          }, {
              label: 'Personnes refusées', // Add label for the dataset
              data: [18, 24, 22, 20, 22],
              borderColor: "#0044ff",
              fill: false
          }]
      },
      options: {
          legend: {
              display: false
          },
          tooltips: {
              callbacks: {
                  title: function(tooltipItem, data) {
                      const datasetIndex = tooltipItem[0].datasetIndex;
                      const datasetLabel = data.datasets[datasetIndex].label;
                      const color = data.datasets[datasetIndex].borderColor;
                      return `${datasetLabel} (${color})`; 
                  },
                  label: function(tooltipItem, data) {
                      const value = tooltipItem.yLabel;
                      return `Value: ${value}`; 
                  }
              }
          }
      }
  });
</script>

<canvas id="myChart2" style="width:100%;max-width:600px;margin-left:280px;margin-top:50px;"></canvas>

<script>
const xValues2 = ["Niveau Sans Bac, Diplôme ou Emploi (Situation  Très Difficile)", "Niveau en baccalauréat", "Niveau Diplômé"]; // Unique variable name
const yValues = [75, 10, 15]; 
const barColors = [
  "#ff6600",
  "#0044ff",
  "#008800"
];

new Chart("myChart2", { 
  type: "pie",
  data: {
    labels: xValues2, // Updated variable name
    datasets: [{
      backgroundColor: barColors,
      data: yValues
    }]
  },
  options: {
    title: {
      display: true,
      text: "Répartition de notre cible:" // Corrected spelling
    }
  }
});
</script>


<div id="description" style=" margin-top: 20px; margin-bottom: 20px;display: flex; flex-wrap: wrap; gap: 20px;">
  <div class="description-paragraph" style="flex: 0 0 calc(40% - 10px); max-width: calc(40% - 10px);margin-left:10%;;">
    <span style="color: #0044ff; font-size: 1.6em;">&bull;Niveau en baccalauréat:</span><br>
    <span style="font-size: 1.2em;">Pour les jeunes orphelins qui ont atteint le niveau du baccalauréat, le programme offre un accompagnement complet jusqu'à l'obtention du diplôme, en mettant l'accent sur l'excellence académique (mention très bien). Cette catégorie se distingue par ses performances exceptionnelles, avec près de 90% des bénéficiaires obtenant leur baccalauréat avec mention bien et ils continuent leur étude supérieure dans des grandes écoles supérieures au Maroc, mais ils couvrent juste 10% de nos dossiers. Le programme couvre l'intégralité des coûts liés à leur éducation (cours du soir, transport...)</span>
  </div>
  <div class="description-paragraph" style="flex: 0 0 calc(40% - 10px); max-width: calc(40% - 10px);">
    <span style="color: #008800; font-size: 1.6em;">&bull;Niveau Diplômé:</span><br>
    <span style="font-size: 1.2em;">Les jeunes orphelins diplômés bénéficient d'un soutien pour trouver un emploi à travers nos partenaires dans divers secteurs d'activité tels que la grande distribution, le commerce, la santé, l'hospitalisation, le sport, et bien d'autres. Cette catégorie représente environ 15% des bénéficiaires. Le programme prend en charge l'ensemble des frais, y compris le transport, le logement, et même la nourriture, pour garantir leur stabilité financière pendant cette transition cruciale.</span>
  </div>
  <div class="description-paragraph" style="flex: 0 0 100%; max-width: 80%;margin-left:10%;">
    <span style="color: #ff6600; font-size: 1.6em;">&bull; Niveau Sans Bac, Diplôme ou Emploi (Situation Très Difficile):</span><br>
    <span style="font-size: 1.2em;width:80%;">Cette catégorie des orphelins, la plus vaste avec environ 75% des bénéficiaires, regroupe des jeunes en situation précaire, sans baccalauréat, diplôme ou emploi. Le programme leur offre une formation à très court terme, aboutissant à l'obtention d'un diplôme ou d'un certificat qui facilite leur insertion sur le marché du travail. Il assure également un accompagnement psychologique essentiel. Tout au long de ce processus, les jeunes reçoivent un soutien complet, couvrant les frais de nourriture, de transport et de logement, jusqu'à ce qu'ils atteignent une situation stable et confortable.</span>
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
  