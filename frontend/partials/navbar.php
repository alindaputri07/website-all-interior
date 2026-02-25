<nav id="menu" class="navbar navbar-default navbar-fixed-top">
  <div class="container"> 
    <!-- Brand and toggle get grouped for better mobile display -->
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse"> 
        <span class="sr-only">Toggle navigation</span> 
        <span class="icon-bar"></span> 
        <span class="icon-bar"></span> 
        <span class="icon-bar"></span> 
      </button>
      <a class="navbar-brand page-scroll">NEST</a> 
    </div>
    
    <!-- Navbar links -->
    <div class="collapse navbar-collapse" id="navbar-collapse">
      <ul class="nav navbar-nav navbar-right">
        <li><a href="#slider" class="page-scroll">Home</a></li>
        <li><a href="#about" class="page-scroll">Tentang Kami</a></li>
        <li><a href="#services" class="page-scroll">Produk</a></li>
      </ul>
    </div>
  </div>
</nav>

<style>
/* Navbar hitam */
#menu.navbar-default {
  background-color: #000; /* hitam */
  border: none;
}

#menu.navbar-default .navbar-nav > li > a {
  color: #fff; /* teks putih */
  transition: color 0.3s;
}

#menu.navbar-default .navbar-nav > li > a:hover,
#menu.navbar-default .navbar-nav > li.active > a {
  color: #9DBE3C; /* warna saat hover atau aktif */
  font-weight: bold;
}

#menu.navbar-default .navbar-brand {
  color: #fff;
  font-weight: bold;
}

#menu.navbar-default .navbar-toggle .icon-bar {
  background-color: #fff;
}
</style>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<!-- Script untuk menu aktif saat scroll -->
<script>
$(document).ready(function() {
    // Smooth scroll
    $('.page-scroll').on('click', function(e) {
        var target = $(this.hash);
        if (target.length) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: target.offset().top - 50
            }, 800);
        }
    });

    // Highlight menu saat scroll
    $(window).on('scroll', function() {
        var scrollPos = $(document).scrollTop() + 55; // offset sedikit
        $('#menu .navbar-nav li a').each(function () {
            var currLink = $(this);
            var refElement = $(currLink.attr("href"));
            if (refElement.position().top <= scrollPos && refElement.position().top + refElement.height() > scrollPos) {
                $('#menu .navbar-nav li').removeClass("active");
                currLink.parent().addClass("active");
            }
        });
    });
});
</script>