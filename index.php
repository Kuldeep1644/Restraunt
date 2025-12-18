<?php
// index.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Taj Indian - Fine Dining</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

  <style>
    :root{
      --accent: #f8b400;
      --dark: #080808;
      --muted: #6c6c6c;
    }
    body{ font-family: 'Poppins', sans-serif; color:var(--dark); margin-top:70px;}
    /* NAV alignment handled in nav.php */
    /* HERO */
    .hero {
      height: calc(100vh - 70px);
      min-height: 520px;
      position: relative;
      display:flex;
      align-items:center;
    }
    .hero::before{
      content:"";
      position:absolute; inset:0; background:rgba(0,0,0,0.45);
    }
    .hero-inner{
      z-index:2; color:#fff; width:100%;
    }
    .brand-title{
      font-family: 'Playfair Display', serif;
      font-size: clamp(36px, 6vw, 64px);
      font-weight:700; letter-spacing:6px;
      margin-bottom:10px;
    }
    .hero-sub{ font-size:18px; color:#f0e9e9; margin-bottom:22px; max-width:720px; }

    .btn-primary-cta{
      background:var(--accent); color:#000; border:none; padding:12px 28px;
      border-radius:30px; font-weight:600;
    }

    /* SECTIONS */
    section { padding:25px 0; }
    .about .lead{ color:var(--muted); line-height:2;}
    .menu-cards .card{ border:0; border-radius:12px; overflow:hidden; box-shadow:0 8px 30px rgba(0,0,0,0.08); }
    .menu-price{ color:var(--accent); font-weight:700; }

    /* Specials (dark) */
    .specials { background:#0b0b0b; color:#fff; position:relative; overflow:hidden;}
    .specials::after{ content:""; position:absolute; inset:0; background:linear-gradient(90deg, rgba(0,0,0,0.25), rgba(0,0,0,0.55));}
    .specials .content{ position:relative; z-index:2; }

    /* gallery */
    .gallery img{ width:100%; height:100%; object-fit:cover; border-radius:8px; display:block; }
    .gallery .grid-item { padding:4px; }
    .gallery .carousel-item img { height:420px; object-fit:cover; width:100%; border-radius:8px; }
    @media (max-width:480px){
      .gallery .carousel-item img { height:320px; }
    }

    /* reservation form */
    .res-form .form-control{ border-radius:8px; }

    footer{ background:#020202; color:#ddd; padding:40px 0; }
    footer a{ color:var(--accent); text-decoration:none; }
    @media (max-width:768px){ .hero { min-height:480px; } .brand-title{ font-size:38px; } }

    .reservation-section {
      background-color: #f7f7f7;
      background-image: url('https://static.vecteezy.com/system/resources/thumbnails/019/526/878/small/3d-white-wave-texture-background-concept-free-vector.jpg');
    }

    .reservation-box {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
      max-width: 700px;
      width: 100%;
      text-align: center;
      padding: 40px 60px;
    }

    .reservation-box h2 {
      font-family: 'Playfair Display', serif;
      font-size: 28px;
      color: #222;
      margin-bottom: 10px;
    }

    .reservation-box h5 {
      color: #e63946;
      font-size: 14px;
      letter-spacing: 1px;
      text-transform: uppercase;
      margin-bottom: 35px;
      font-weight: 600;
    }
   
    .form-line {
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid #ccc;
      padding: 12px 0;
      margin-bottom: 25px;
    }

    .form-line i {
      font-size: 24px;
      color: #777;
      margin-right: 10px;
      flex-shrink: 0;
    }

    .form-line select,
    .form-line input {
      border: none;
      outline: none;
      width: 100%;
      font-size: 16px;
      color: #e63946;
      background: transparent;
      appearance: none;
      padding: 0;
    }

    .form-line select:focus,
    .form-line input:focus {
      outline: none;
      box-shadow: none;
    }

    .form-line .dropdown-icon {
      color: #777;
      font-size: 18px;
      margin-left: 10px;
    }

    .btn-reserve {
      background-color: #e63946;
      border: none;
      color: #fff;
      font-size: 16px;
      font-weight: 500;
      padding: 10px 30px;
      border-radius: 50px;
      transition: all 0.3s ease;
    }

    .btn-reserve:hover {
      background-color: #c72d3d;
    }

    @media (max-width: 576px) {
      .reservation-box {
        padding: 25px;
      }
    }

    /* === Function Room Section === */
    .function-room {
      background-color: #fff;
      padding: 50px 0;
    }
    .function-room h2 {
      font-family: 'Playfair Display', serif;
      font-size: 38px;
      font-weight: 700;
      text-align: center;
      margin-bottom: 40px;
    }
    .function-room p {
      color: #444;
      line-height: 1.8;
      text-align: center;
      max-width: 900px;
      margin: 0 auto 30px;
      font-size: 16px;
    }
    .function-room form {
      max-width: 600px;
      margin: 0 auto;
    }
    .function-room .form-control {
      border: 1px solid #aaa;
      border-radius: 0;
      padding: 12px;
      margin-bottom: 20px;
      text-align: center;
      font-size: 17px;
    }
    .function-room .btn {
      display: block;
      width: 100%;
      padding: 12px;
      font-weight: 600;
      background-color: #000;
      color: #fff;
      border-radius: 0;
      border: none;
      transition: 0.3s;
    }
    .function-room .btn:hover {
      background-color: #333;
    }

    /* footer fixed bottom styling tweak so it doesn't cover small screens content */
    .bottom-fixed {
      position: fixed;
      left: 0;
      right: 0;
      bottom: 0;
      background:#0b0b0b;
      z-index:999;
      padding:10px 0;
    }

    /* ensure body bottom padding so content not hidden behind the fixed footer */
    body { padding-bottom: 70px; }
  </style>
</head>
<body>

  <!-- include your nav -->
  <?php include 'nav.php'; ?>

  <!-- HERO -->
   <section id="home">
  <header class="hero">
    <div class="container-fluid hero-inner">
      <div class="row">
        <div class="col-12 px-0">
          <div class="position-relative w-100" style="height:590px; overflow:hidden;">
            <video src="static/videos/7.mp4" class="w-100 h-100 object-fit-cover" autoplay muted loop playsinline style="position:absolute; top:0; left:0;"></video>
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-center align-items-center" style="z-index:2; color:#fff;">
              
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>
  </section> 

  <!-- ABOUT -->
<section id="about">
  <section class="about">
    <div class="container" style="margin-top:-40px;">
      <div class="row align-items-center gx-5">
        
        <!-- ===== VIDEO SECTION ===== -->
        <div class="col-lg-6" style="margin-top: 80px;">
          <video id="player" class="img-fluid rounded-3 shadow-sm w-100" playsinline controls
           style="height:360px; max-height:360px; object-fit:cover;">
            <source src="static/videos/5.mp4" type="video/mp4" />
            Your browser does not support the video tag.
          </video>
        </div>

        <!-- ===== TEXT SECTION ===== -->
        <div class="col-lg-6">
          <h2 style="font-family:'Playfair Display', serif; font-size:30px; text-align:center;">
            KEEPING IT IN THE FAMILY
          </h2>
          <p class="lead" style="font-size:15px; margin-top:20px;">
            Taj Indian Restaurant offers authentic Indian cuisine, often with a local touch, focusing on flavorful curries from  indian cuisine and startters from a traditional tandoor oven. <br>
             Taj Indian offers authentic  Indian cuisine served in comfortable  surroundings, meaning you can indulge in the most delicious food around, while relaxing with friends and family. <br>
              Immerse yourself in what can only be described as one of the best Indian restaurant to be found in Almeria (Arboleas). A welcoming atmosphere for both locals and tourists. 
              </p><br>
            <h4 style="font-family:'Playfair Display', serif; font-size:15px;">
           ATMOSPHERE AND SERVICE
          </h4>
        <p class="lead" style="font-size:15px; margin-top:20px;">
            Authentic experience: Taj Indian Restaurant aim to provide an authentic Indian dining experience, sometimes blending traditional recipes with local sensibilities. <br>

            Friendly and attentive staff: Staff are friendly, welcoming, and attentive to customer needs.
          </p>
        </div>
      </div>
    </div>
  </section>
</section>


  <!-- MENU HIGHLIGHTS -->
   <section id="menu">
<section class="menu-cards" style="padding-left:0; padding-right:0;">
  <div class="container-fluid text-center px-0">
    <div class="position-relative w-100 m-0">
      <h2 style="font-family:'Playfair Display', serif; font-size:36px; position:absolute; top:24px; left:0; right:0; z-index:2; color:#fff; text-shadow:0 2px 12px rgba(0,0,0,0.5);">
        <br>FOOD & DRINKING MENU
        <p style="font-size:18px; margin-top:10px;">SERVE DAILY</p>
      </h2>
      

      <!-- DROPDOWN MENU (TOP-RIGHT CORNER) -->
      <div class="dropdown position-absolute" style="top:25px; right:40px; z-index:3;">
        <button class="btn btn-light dropdown-toggle shadow" type="button" id="menuDropdown" data-bs-toggle="dropdown" aria-expanded="false">
          VIEW OUR MENU
        </button>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="menuDropdown">
          <li>
        <a class="dropdown-item" href="static/menu/menu.pdf" target="_blank">
          Taj Indian Menu
        </a>
          </li>
        </ul>
      </div>

      <!-- IMAGE SLIDER -->
      <div id="menuSlider" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner rounded-3 shadow" style="overflow:hidden;">
          <div class="carousel-item active">
            <img src="static\images\8.jpg"
              class="d-block w-100"
              style="height:780px; object-fit:cover;">
          </div>
          <!-- You can add more slides if needed -->
        </div>

        <!-- SLIDER CONTROLS -->
        <button class="carousel-control-prev" type="button" data-bs-target="#menuSlider" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#menuSlider" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>
      </div>
    </div>
  </div>
</section>



  <!-- SPECIALS / EVENTS -->
  <section class="latest-offers py-5" style="background-color:#fff;">
  <div class="container text-center">
    <!-- Section Title -->
    <h2 style="font-family:'Playfair Display', serif; font-size:32px; font-weight:600; letter-spacing:1px; margin-bottom:40px;">
      DAILY LUNCH MENU
    </h2>

    <!-- Offer Box -->
    <div class="offer-box mx-auto p-6 p-md-8" 
       style="max-width:1050px; border:1px solid #222; background-color:#fff; box-shadow:0 2px 10px rgba(0,0,0,0.05);">
      <img src="static/images/image.png" alt="Special Offer" class="img-fluid rounded" style="width:150%; height:auto;">
    </div>

</div>

    </div>
  </div>
</section>
</section><hr>


  <!-- RESERVATION CTA (link to full reservation page) -->
  <section id="reservation">
    <section class="reservation-section py-4">
      <div class="container">
        <div class="d-flex justify-content-center align-items-center">
          <div class="reservation-box">
            <h2>Complete your reservation</h2>
            <h5>SELECT NUMBER OF PEOPLE & DATE</h5>

            <!-- Replaced the inline reservation form with a single link to the reservation page -->
            <div class="text-center mt-4">
              <a href="home.php" class="btn btn-reserve mt-3" role="button" style="border:2px solid #0f0;">
                RESERVE NOW
              </a>
            </div>

          </div>
        </div>
      </div>
    </section>
  </section>


<!-- GALLERY -->

<section class="gallery py-5">
  <div class="container">
    <h2 style="font-family:'Playfair Display', serif; font-size:34px;" class="text-center mb-4">Gallery</h2>

    <?php
      // your images
      $images = [
        "static/images/11.jpg",
        "static/images/2.jpg",
        "static/images/3.jpg",
        "static/images/13.jpg",
        "static/images/16.jpg",
        "static/images/18.jpg",
        "static/images/10.jpg",
        "static/images/9.jpg"
      ];
    ?>

    <!-- MOBILE: single-image carousel (visible on small screens only) -->
    <div id="mobileGalleryCarousel" class="carousel slide d-block d-md-none mb-4" data-bs-ride="carousel">
      <div class="carousel-indicators">
        <?php foreach($images as $idx => $img): ?>
          <button type="button" data-bs-target="#mobileGalleryCarousel" data-bs-slide-to="<?php echo $idx; ?>" <?php if($idx===0) echo 'class="active" aria-current="true"'; ?> aria-label="Slide <?php echo $idx+1; ?>"></button>
        <?php endforeach; ?>
      </div>
      <div class="carousel-inner">
        <?php foreach($images as $idx => $img): ?>
          <div class="carousel-item <?php echo $idx===0 ? 'active' : ''; ?>">
            <img src="<?php echo $img; ?>" class="d-block w-100 mobile-carousel-img" alt="Gallery image <?php echo $idx+1; ?>" data-src="<?php echo $img; ?>">
          </div>
        <?php endforeach; ?>
      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#mobileGalleryCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#mobileGalleryCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>

    <!-- DESKTOP/TABLET: grid gallery (visible on md+ only) -->
    <div class="row g-0 d-none d-md-flex">
      <?php foreach($images as $idx => $img):
        // compute classes similar to your previous logic if you want
        $colClass = 'col-6 col-md-3 grid-item';
        $style = 'cursor:pointer;';
        // (optionally tweak sizes)
      ?>
        <div class="<?php echo $colClass; ?>" style="padding:8px;">
          <img src="<?php echo $img; ?>" alt="" class="rounded gallery-img" style="height:220px; width:100%;">
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Modal (shared) -->
    <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-transparent border-0">
          <img id="modalImage" src="" class="w-100 rounded" style="max-height:90vh; object-fit:contain;">
        </div>
      </div>
    </div>

  </div>
</section>


<!-- ✅ FUNCTION ROOM SECTION -->
<section class="function-room">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <img src="static/images/4.png"  class="img-fluid rounded shadow" style="height:450px">
      </div>
      <div class="col-md-6">
      <h2>FUNCTIONS</h2>
        <p>Altogether Taj Indian has a capacity of 62 people including a  extra space avaliable for upto 100 people.Furnished to a high standard, our restaurant is perfect for birthday parties or special occasions.</p>
        <p>We can cater a bespoke menu for your every need. You can tailor your package from our main menu and leave the rest to us for the perfect event.</p>
        <form action="function.php" method="post">
          <input type="text" class="form-control" name="name" placeholder="Name" required>
          <input type="email" class="form-control" name="email" placeholder="Email" required>
          <input type="text" class="form-control" name="phone" placeholder="Phone Number" required>
          <button type="submit" class="btn" name="submit">ENQUIRE NOW</button>
        </form>
      </div>
    </div>
  </div>
</section>
</section>


<!-- FOOTER -->
 <section id="contact">
<footer class="mt-5" style="background:#0b0b0b; color:#ddd; padding:60px 0 30px;">
  <div class="container">
    <!-- Map Embed: Full Row -->
    <div class="row mb-4">
      <div class="col-12">
        <div class="ratio ratio-16x9 rounded shadow overflow-hidden">
          <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3169.341585909208!2d-2.0947513!3d37.3537499!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd65363d4cd0738b%3A0xb7134792f270e531!2sRestaurante%20Taj%20Indian!5e0!3m2!1sen!2sin!4v1696530000000!5m2!1sen!2sin"
            width="100%" height="250" style="border:0;" 
            allowfullscreen="" loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>
      </div>
    </div>

    <hr class="my-4" style="border-color:#333;">
    <div class="text-center mb-4">
      <h3 style="font-family:'Playfair Display', serif; color:#f8b400; letter-spacing:2px;">LET'S KEEP IN TOUCH</h3>
      <hr style="width:80px; margin:10px auto; border:2px solid #f8b400;">
    </div>

    <div class="row align-items-center">
      <!-- Contact Info -->
      <div class="col-md-6 mb-4 mb-md-0">
      <h5 style="font-family:'Playfair Display', serif; color:#fff; font-size:22px;">Taj Indian Restaurant</h5>
      <p style="font-size:15px; line-height:1.8;">
        <i class="bi bi-geo-alt-fill" style="color:#f8b400;"></i>
        &nbsp; Arboleas, Almería, Spain
        <br>
        <i class="bi bi-telephone-fill" style="color:#f8b400;"></i>
        &nbsp; +950633278
        <br>
        <i class="bi bi-whatsapp" style="color:#25d366;"></i>
        &nbsp; <a href="https://wa.me/34623287228" target="_blank" style="color:#25d366; text-decoration:none;">623287228</a>
        <br>
        <i class="bi bi-clock-fill" style="color:#f8b400;"></i>
        &nbsp; <strong>Mon – Sun:</strong> 12:00 PM – 4:00 PM, 6:00 PM – 11:30 PM
        <br>
        <i class="bi bi-facebook" style="color:#f8b400;"></i>
        &nbsp; <a href="https://www.facebook.com/share/1GS4mYsj9t/" target="_blank" style="color:#f8b400; text-decoration:none;">Visit our Facebook Page</a>
        <br>
        <i class="bi bi-instagram" style="color:#f8b400;"></i>
        &nbsp; <a href="https://www.instagram.com/tajindia_arbolea?igsh=MWU3MHh6czZmeHIyMg%3D%3D&utm_source=qr" target="_blank" style="color:#f8b400; text-decoration:none;">Follow us on Instagram</a>
      </p>
      </div>
      <!-- Message Form -->
      <div class="col-md-6">
      <form method="post" action="send-message.php" class="bg-dark p-4 rounded shadow-sm">
        <div class="mb-3">
        <label for="email" class="form-label text-light" >Email Address</label>
        <input type="email" class="form-control" id="email" name="email" required placeholder="your@email.com">
        </div>
        <div class="mb-3">
        <label for="subject" class="form-label text-light">Subject</label>
        <input type="text" class="form-control" id="subject" name="subject" required placeholder="Subject">
        </div>
        <div class="mb-3">
        <label for="message" class="form-label text-light">Message</label>
        <textarea class="form-control" id="message" name="message" rows="4" required placeholder="Type your message here"></textarea>
        </div>
        <button type="submit" name="submit" class="btn btn-primary" style="background:#f8b400; color:#222; border:none; font-weight:600;">Send Message</button>
      </form>
      </div>
    </div>
<br><br>
    <!-- Bottom Line -->
    <div class="row">
      <div class="col text-center bottom-fixed">
        <small style="color:#888;">© <?php echo date("Y"); ?> Taj Indian Restaurant — All Rights Reserved</small>
        <br>
        <small style="color:#555;"> <a href="#home" style="color:#f8b400; text-decoration:none;">Taj Indian</a></small>
      </div>
    </div>
  </div>
</footer>
</section>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<!-- FontAwesome for icons in form -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Open modal when a gallery image is clicked (works for grid and mobile carousel)
  document.addEventListener('DOMContentLoaded', function () {
    // Bootstrap modal instance
    var galleryModalEl = document.getElementById('galleryModal');
    var modalImage = document.getElementById('modalImage');
    var galleryModal = new bootstrap.Modal(galleryModalEl, {});

    // handle clicks on grid images
    document.querySelectorAll('.gallery-img').forEach(function(img){
      img.addEventListener('click', function(e){
        var src = e.currentTarget.getAttribute('src') || e.currentTarget.dataset.src;
        modalImage.setAttribute('src', src);
        galleryModal.show();
      });
    });

    // handle clicks on mobile carousel images
    document.querySelectorAll('#mobileGalleryCarousel .mobile-carousel-img').forEach(function(img){
      img.addEventListener('click', function(e){
        var src = e.currentTarget.getAttribute('src') || e.currentTarget.dataset.src;
        modalImage.setAttribute('src', src);
        galleryModal.show();
      });
    });

    // Optional: pause carousel when modal opens, resume when closed
    var mobileCarouselEl = document.getElementById('mobileGalleryCarousel');
    if (mobileCarouselEl) {
      mobileCarouselEl.addEventListener('slid.bs.carousel', function () {
        // no-op, placeholder if you want to do something on slide
      });
      galleryModalEl.addEventListener('show.bs.modal', function () {
        // pause carousel when modal shown
        var carousel = bootstrap.Carousel.getInstance(mobileCarouselEl);
        if (carousel) carousel.pause();
      });
      galleryModalEl.addEventListener('hidden.bs.modal', function () {
        var carousel = bootstrap.Carousel.getInstance(mobileCarouselEl);
        if (carousel) carousel.cycle();
      });
    }
  });
</script>
</body>
</html>
