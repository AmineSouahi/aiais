<style>
    table {
        width: 100%;
        border-collapse: collapse;
        border-spacing: 0;
    }

    th, td {
        padding: 8px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        background-color: #f2f2f2;
    }

    tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    tr:hover {
        background-color: #ddd;
    }

    .btn {
        padding: 8px 12px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-info {
        background-color: #008800;
        color: white;
        margin-bottom: 10px;
        margin-top: 30px;
    }

    .btn-info:hover {
        background-color: #006600;
    }

    .btn-danger {
        background-color: #ff6600;
        color: white;
        margin-top: 10px;
    }

    .btn-danger:hover {
        background-color: #cc5500;
    }
    a {
      text-decoration: none;
    }

    .header {
      display: flex;
      justify-content: space-between;
      background-color: #D9D9D9;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      align-items: center;
      transition: top 0.5s;
      height: 50px;
      border: grey solid 1px;
    }

    .social-icons,
    .menu-items {
      display: flex;
    }

    .social-icons {
      padding-left: 100px;
      padding-top: 5px;
    }
    .menu-items {
      padding-right: 100px;
    }

    .social-icons img {
      width: 25px;
      height: auto;
    }

    .menu-items a,
    .social-icons a {
      color: black;
      margin-right: 20px;
    }

    .navbar {
      display: flex;
      align-items: center;
      background-color: white;
      position: relative;
      height: 80px;
      top: 70px;
      left: 0;
      width: 100%;
      z-index: 1000;
      transition: top 0.3s;
      margin-bottom: 100px;
    }

    .navbar.sticky {
      position: fixed;
      top: 0;
    }

    .logo {
      margin-left: 20px;
    }

    .nav-links {
      display: flex;
      margin-left: auto;
      padding-right: 150px;
    }

    .nav-links a {
      color: black;
      text-decoration: none;
      font-size: 16px;
      margin-right: 20px;
    }

    .nav-buttons {
      display: flex;
      margin-right: 10px;
      
    }

    .nav-buttons a {
      color: white;
      text-decoration: none;
      font-size: 12px;
      padding: 10px 15px;
      border-radius: 5px;
    }

    .logo img {
      height: 80px;
      width: auto;
    }

    .donate {
      background-color: #008800;
      margin-right: 10px;
    }

    .menu-items a:hover {
      color: #C90111;
    }

    .partner {
      background-color: #C90111;
    }
    .footer {
    background-color: #333;
    color: #fff;
    padding: 20px;
    display: flex;
    flex-wrap: wrap; /* Allow items to wrap to the next line if there isn't enough space */
    justify-content: space-between;
    align-items: flex-start; /* Align items to the start of the flex container */
    margin-top: 50px;
}
.footer > div {
    flex: 0 0 calc(33.33% - 20px); /* Divide the container into three equal parts with a margin */
    margin-bottom: 20px; /* Add margin at the bottom of each div */
}
.footer h3 {
    font-size: 18px;
    margin-bottom: 10px;
}

.contact-details,
.social-media,
.donation-info,
.copyright {
    text-align: center;
    align-items: center
}

.social-media img {
    width: 30px;
    height: auto;
    margin: 0 5px;
}
a{
    color:white;
}
.footer a:hover{
    color: #C90111;
}
.contact-details p{
   margin-left: 10px
}
.copyright {
    flex-basis: 100%; /* Make the copyright div take up the full width */
    text-align: center; /* Center the text in the div */
    order: 3; /* Set the order to ensure it appears at the bottom */
    margin-left: 400px;
}
.second-button a:hover{
  color: #008800;
}
</style>
<div class="header">
    <div class="social-icons">
      <a href="https://mail.google.com/mail/u/0/#inbox?compose=DmwnWtMgBVQbcqLvssBhBSZGHbpqFXPXqqPzWPwSDwrzHBNJczsKFhBGDCdMcfQzrwgqBmFVGVHV" target="_blank"><img src="email.png" alt="Email" ></a>
      <a href="https://web.facebook.com/Hani.elharraq?_rdc=2&_rdr" target="_blank"><img src="facebook.png" alt="Facebook"></a>
      <a href="#" target="_blank"><img src="instagram.png" alt="instagram"></a>
      <a href="https://www.linkedin.com/in/hani-el-harraq-b70196119/" target="_blank"><img src="linkedin.png" alt="linkedin"></a>
      <!-- Add more icons if needed -->
    </div>
    <div class="menu-items">
      <a href="/donation">Don en ligne</a>
      <a href="/donation">Don</a>
      <a href="">Nous rejoindre</a>
      <a href="">FAQ</a>
      <a href="">Contacts</a>
    </div>
  </div>

  <div class="navbar" id="navbar">
    <div class="logo">
      <a href="/"><img src="logo.jpg" alt="Logo"></a>
    </div>
    <div class="nav-links">
      <a href="quiNousSomme">Qui nous sommes</a>
      <a href="Cequenousfaisons">Ce que nous faisons</a>
      <a href="Noussoutenir">Nous soutenir</a>
      <a href="/post">News</a>
    </div>

    <div class="nav-buttons">
      <div class="first-button"><a href="/donation" class="donate">Don</a></div>
      <div class="second-button"><a href="/partenair" class="partner">Partenaire</a></div>
    </div>
  </div>
<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($volunteers as $volunteer)
            <tr>
                <td>{{ $volunteer->full_name }}</td>
                <td>{{ $volunteer->email }}</td>
                <td>
                    <a href="{{ route('volunteers.show', $volunteer->id) }}" class="btn btn-info">Show</a>
                    <form action="{{ route('volunteers.destroy', $volunteer->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                   
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
<div class="footer">
    <div class="contact-details">
        <h3>Contact</h3>
        <p>Telephone: 06 38 01 49 69</p>
        <p>Phone: 05 26 62 26 26</p>
        <p>Email: <a style="
        text-decoration:none" href="https://mail.google.com/mail/u/0/#inbox?compose=DmwnWtMgBVQbcqLvssBhBSZGHbpqFXPXqqPzWPwSDwrzHBNJczsKFhBGDCdMcfQzrwgqBmFVGVHV" target="_blank">contact.aiais@gmail.com</a></p>
        <p>Location:<a style="
            text-decoration:none;" href="https://www.google.com/maps/place/Centre+Danton/@33.5801248,-7.6379983,19.37z/data=!4m6!3m5!1s0xda7d3c97716ea2d:0x267e7ae6243ff817!8m2!3d33.5803483!4d-7.6377105!16s%2Fg%2F11khxtrsyh!5m1!1e1?entry=ttu" target="_blank">45 Bd Bir Anzarane <br> 1er étage N°1 Maarif Casablanca </a></p>
    </div>
    
    <div class="social-media">
      <h3>Réseaux Sociaux</h3>
        <a href="#" target="_blank">Linkedin<img src="linkedin.png" alt="LinkedIn"></a><br>
        <a href="#" target="_blank">facebook<img src="facebook.png" alt="Facebook"></a><br>
        <a href="#" target="_blank">instagram<img src="instagram.png" alt="Instagram"></a>
    </div>
  
    <div class="donation-info">
        <h3>Donation</h3>
        <h4>voulez-vous faire une Donation?</h4>
        <p>Voila note RIB: 011 780 0000772000006736 41</p>
        <h4>ou tu peux faire un don en ligne?</h4>
        <p><a href="#">click ici</a> </p>
    </div>
    <br><br><br>
    <div class="copyright" style="badding-bottom: 10px">
        <p>&copy; 2024 Your Website Name. All rights reserved.</p>
        <p ><a href="https://www.linkedin.com/in/imad-guidouh" target="_blank">a Panda creation</a></p>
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
    