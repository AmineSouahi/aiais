<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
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
  
  .header .date-time {
    color: #fff;
    font-size: 14px;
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
 .donation-section {
            max-width: 600px;
            margin: 60px auto;
            padding: 40px;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            height:50vh;
        }

        .donation-section h1 {
            font-size: 32px;
            font-weight: 700;
            color: #1d1d1f;
            margin-bottom: 30px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 30px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #1d1d1f;
        }

        .form-group input {
            width: 100%;
            padding: 15px;
            border: 1px solid #d2d2d7;
            border-radius: 8px;
            font-size: 17px;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #0071e3;
        }

        .currency-note {
            font-size: 14px;
            color: #86868b;
            margin-top: 10px;
        }

        .submit-btn {
            display: block;
            width: 100%;
            padding: 15px;
            background-color: #0071e3;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .submit-btn:hover {
            background-color: #0077ED;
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
    <title>AIAIS</title>
  </head>
  <body>
    @include('partials.navbar')
 
  <section class="donation-section">
        <h1>Faites un don</h1>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        <form action="{{ route('donation.create') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="amount">Montant du don (MAD)</label>
                <input type="number" id="amount" name="amount" min="1" step="1" placeholder="Entrez le montant" required>
                <p class="currency-note">Le montant sera converti en USD pour le traitement par PayPal.</p>
            </div>
            <button type="submit" class="submit-btn">Faire un don avec PayPal</button>
        </form>
    </section>
    <script>
      var amountInput = document.getElementById('montant');
      var submitButton = document.getElementById('stripe-button');

      amountInput.addEventListener('input', function () {
          var amountError = document.getElementById('amount-error');
          if (amountInput.value < 100) {
              amountError.innerText = 'Le montant doit être au moins 100 DH.';
              submitButton.disabled = true;
          } else {
              amountError.innerText = '';
              submitButton.disabled = false;
          }
      });
  </script>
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
 