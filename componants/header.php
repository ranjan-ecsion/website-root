<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<nav class="navbar navbar-luxury fixed-top">

<div class="container">

<a class="navbar-brand brand-lockup" href="indix.php">
<span class="brand-serif">Premier</span>
<span class="brand-mono">Property Management · Est. 2006</span>
</a>

<button class="navbar-toggler navbar-toggler-luxury" aria-label="Toggle Menu">
    &#9776;
</button>

<div class="navbar-collapse" id="luxuryNavbar">

<div class="navbar-nav">

<a class="nav-link nav-link-luxury" href="index.php">Home</a>

<a class="nav-link nav-link-luxury" href="about.php">About Us</a>

<a class="nav-link nav-link-luxury" href="services.php">Services</a>

<a class="nav-link nav-link-luxury" href="property.php">Property</a>

<a class="nav-link nav-link-luxury" href="blog.php">Blogs</a>

<a class="nav-link nav-link-luxury" href="contact.php">Contact</a>

</div>

<div class="header-action">

<a href="contact.php" class="btn-header-luxury">
Request Consultation
</a>

</div>

</div>

</div>

</nav>

</header>
<script>

const toggle = document.querySelector(".navbar-toggler");
const menu = document.querySelector(".navbar-collapse");

toggle.addEventListener("click", () => {

    menu.classList.toggle("show");

    toggle.innerHTML = menu.classList.contains("show")
        ? "&times;"
        : "&#9776;";

});

window.addEventListener("resize", () => {

    if(window.innerWidth > 991){

        menu.classList.remove("show");
        toggle.innerHTML = "&#9776;";

    }

});
</script>

</body>


</html>