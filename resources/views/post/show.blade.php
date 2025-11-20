<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/post.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"
    />
    <style>
      .post-header img {
          width: 100%;
          height: auto; /* Change from fixed height to auto */
          object-fit: contain; /* Change from cover to contain */
          max-height:450px; /* Add a max-height to limit very tall images */
          background-color: #f5f5f5;
}
.post-header {
  display: flex;
  flex-direction: column;
  align-items: center;
}
.post-container {
  max-width: 80rem;
  margin-top: 2rem;
  padding: 20px;
  border-radius: 8px;
}

.post-container h1 {
  font-size: 1.4rem;
  margin-bottom: 1rem;
  color: #c81813;
}

.post-info {
  margin-bottom: 2rem;
}

.post-info h2 {
  font-size: 1.2rem;
}

.post-info h3 {
  font-size: 1rem;
}

.post-container p {
  font-size: 16px;
  margin-bottom: 1rem;
  line-height: 2;
}

.comments {
  margin-top: 2rem;
  padding: 1rem 5rem;
  background-color: #f9f9f9;
  border-radius: 8px;
}

.comment-form {
  margin-bottom: 2rem;
}

.form-group {
  margin-bottom: 1rem;
}

form {
  margin-top: 2rem;
}

label {
  display: block;
  font-weight: bold;
  margin-bottom: 0.5rem;
}

input,
textarea {
  width: 100%;
  padding: 0.5rem;
  border: 1px solid #ccc;
  border-radius: 4px;
}

.btn {
  background-color: #c81813;
  color: #fff;
  padding: 0.5rem 1rem;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.comments-list ul {
  list-style: none;
}

.comments-list h3 {
  margin-bottom: 1rem;
}

.comment {
  border: 1px solid #ccc;
  border-radius: 4px;
  padding: 1rem;
  margin-bottom: 1rem;
}

.comment-header {
  display: flex;
  align-items: center;
  margin-bottom: 0.5rem;
}

.comment-header img {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  margin-right: 0.5rem;
}

.comment-info h4 {
  margin: 0;
}

.comment-info p {
  margin: 0;
  font-size: 0.8rem;
  color: #666;
}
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

.admn-edit{
    background-color: #204f01;
    color: white
  }
  
  .admn-delete{
    background-color: #c81813;
    color: white
  }


/* Carousel Navigation */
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
  object-fit: contain;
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
  height: 300px;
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
    height: 6500px;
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
    height: 650px !important;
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
.social-icons a:nth-child(1) img{
        width: 25px;
        height: 25px;
    }

    <style>
        .video-container {
            position: relative;
            width: 100%;
            max-width: 1920px;
            margin: 0 auto;
            overflow: hidden;
            border-radius: 20px;
            background-color: #f0f0f0; /* Light gray background */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
        }
        .video-player {
            width: 100%;
            height: auto;
            display: block;
            background-color: #000; 
        }
        .play-button {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80px;
            height: 80px;
            background-color: rgba(0, 0, 0, 0.6);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .play-button:hover {
            background-color: rgba(0, 0, 0, 0.8);
        }
        .play-button::after {
            content: '';
            width: 0;
            height: 0;
            border-top: 20px solid transparent;
            border-bottom: 20px solid transparent;
            border-left: 30px solid white;
            margin-left: 5px;
        }
        .custom-controls {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            padding: 10px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .video-container:hover .custom-controls {
            opacity: 1;
        }
        .control-button {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            margin-right: 10px;
        }
        .progress-bar {
            flex-grow: 1;
            height: 5px;
            background-color: rgba(255, 255, 255, 0.3);
            cursor: pointer;
            position: relative;
        }
        .progress {
            height: 100%;
            background-color: #ff0000;
            width: 0;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/index.css')}}" />
    <title>AIAIS</title>
  </head>
  <body>
    @include('partials.navbar')
    
    <div class="post-header">
     @if ($post->image)
      @php
        $images = array_values(array_filter([
            $post->image,
            $post->image1,
            $post->image2,
            $post->image3,
            $post->image4,
            $post->image5,
        ]));
      @endphp
      @if(!empty($images))
      <div class="post-images" style="display:flex;flex-wrap:wrap;gap:15px;">
        @foreach($images as $imagePath)
          <img src="{{ asset('storage/' . $imagePath) }}" alt="{{ $post->title }}" style="max-width:260px;border-radius:10px;border:1px solid #eee;padding:6px;background:#fff;">
        @endforeach
      </div>
      @endif
    @endif
      <div class="post-container">
        <h1>
          {{ $post->title }}
        </h1>
        <div class="post-info">
          <h2>Par Association Al Amal</h2>
          <h3>Le {{ $post->post_date }}</h3>
        </div>
        <div class="post-content">
          <p>
            {{ $post->description }}
          </p>
        </div>
        @if($post->video)
            <h1 style="margin:60px 0 20px 0;">Video</h1>
            <div class="video-container">
                <video class="video-player" poster="{{ asset('storage/' . $post->thumbnail) }}">
                    <source src="{{ asset('storage/' . $post->video) }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                <div class="play-button"></div>
                <div class="custom-controls">
                    <button class="control-button play-pause">▶</button>
                    <div class="progress-bar">
                        <div class="progress"></div>
                    </div>
                </div>
            </div>
        @endif
        @auth
          
        
        <div class="admn-btns">
          <button class="admn-edit"> <a style="background-color: #204f01; text-decoration: none;" href="{{ route('post.edit', $post->id) }}" class="btn btn-primary">EDITER LE POST</a></button>
          
          <form action="{{ route('post.destroy', $post->id) }}" method="post" style="display: inline;">
            @csrf
            @method('DELETE')
            <button class="admn-delete"> SUPPRIMER LE POST </button>
        </form>
        
        </div> 
        @endauth
      </div>
    </div>
   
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
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('.video-container');
            const video = container.querySelector('.video-player');
            const playButton = container.querySelector('.play-button');
            const playPauseButton = container.querySelector('.play-pause');
            const progressBar = container.querySelector('.progress-bar');
            const progress = container.querySelector('.progress');

            function togglePlay() {
                if (video.paused) {
                    video.play();
                    playPauseButton.textContent = '❚❚';
                    playButton.style.display = 'none';
                } else {
                    video.pause();
                    playPauseButton.textContent = '▶';
                    playButton.style.display = 'flex';
                }
            }

            function updateProgress() {
                const percent = (video.currentTime / video.duration) * 100;
                progress.style.width = `${percent}%`;
            }

            function scrub(e) {
                const scrubTime = (e.offsetX / progressBar.offsetWidth) * video.duration;
                video.currentTime = scrubTime;
            }

            playButton.addEventListener('click', togglePlay);
            video.addEventListener('click', togglePlay);
            playPauseButton.addEventListener('click', togglePlay);
            video.addEventListener('timeupdate', updateProgress);
            progressBar.addEventListener('click', scrub);
        });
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
