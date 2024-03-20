<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="/css/donation.css" />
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
 
 
 
.container{
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    padding: 100px 0;
    width: 100%;
}
 
 
.don-container{
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    margin-top: 4rem;
}
 
.don-container .left{
    background-color: #204f01;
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
    </style>
    <title>Document</title>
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
          <a href="/partenair" class="partner">Partenaire</a>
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
 
    <section class="container">
      <h1 class="title">Faites un don</h1>
      @if (session('success'))
      <div class="alert alert-success">
          {{ session('success') }}
      </div>
  @endif
      <div class="don-container">
        <div class="left">
          <h2>avec votre carte</h2>

          <form action="{{ route('stripe.post') }}" method="post" id="payment-form">
            @csrf
            <div class="inp">
                <div class="form-group">
                    <label for="nom">Nom et Prénom:</label>
                    <input type="text" id="name" name="name" placeholder="Nom et Prénom" />
                </div>
                <div class="form-group">
                    <label for="montant">Montant:</label>
                    <input type="number" id="montant" name="amount" placeholder="Minimum: 100DH" />
                </div>
            </div>
            <button type="submit" class="submit-btn" id="stripe-button">
                <div class="stripe-container">
                    <script
                        src="https://checkout.stripe.com/checkout.js"
                        class="stripe-button"
                        data-key="{{ env('STRIPE_KEY') }}"
                        data-amount="" <!-- Update this with the amount in cents -->
                        data-name="Stripe Demo"
                        data-description="Widget"
                        data-image="https://stripe.com/img/documentation/checkout/marketplace.png"
                        data-locale="auto"
                        data-zip-code="true"
                        data-currency="mad"
                        data-color="#a2140f"
                        data-label="faire le don"
                    ></script>
                </div>
            </button>
        </form>
        </div>        
        <div class="right">
          <div class="bank-details">
            <p>ou vous pouvez envoyer un virement sur ce RIB:</p>
            <p>Banque: BMCE</p>
            <p>RIB: 011780000077200000673841</p>
            <p>
              Titulaire: Association initiative al amal pour l'integration
              sociale
            </p>
          </div>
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
 