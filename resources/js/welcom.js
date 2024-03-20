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



