<?php
// Ambil semua data profile
$qprofile = "SELECT * FROM profile";
$resultprofile = mysqli_query($connect, $qprofile) or die(mysqli_error($connect));

$profiles = [];
while ($item = $resultprofile->fetch_object()) {
    $profiles[] = $item;
}
?>
<style>
#slider {
  position: relative;
  width: 100%;
  height: 100vh;
  overflow: hidden;
}

.slide {
  position: absolute;
  width: 100%;
  height: 100%;
  background-size: cover;
  background-position: center;
  opacity: 0;
  transition: opacity 1s ease-in-out;
}

.slide.active {
  opacity: 1;
}

.slide-text {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  text-align: center;
  color: #fff;
  text-shadow: 2px 2px 6px rgba(0,0,0,0.7);
}

.slide-text h1 {
  font-size: 3.5rem;
  text-transform: uppercase;
  margin-bottom: 20px;
}

.slide-text p {
  font-size: 1.2rem;
  margin-bottom: 20px;
}

.btn-custom {
  background-color: #9DBE3C;
  color: #fff;
  padding: 12px 30px;
  border-radius: 30px;
  text-decoration: none;
  font-size: 1rem;
  transition: 0.3s;
}

.btn-custom:hover {
  background-color: #7da32e;
}
</style>

<div id="slider">
  <?php foreach ($profiles as $i => $p): ?>
    <div class="slide <?= $i===0 ? 'active' : '' ?>" style="background-image: url('../storages/profile/<?= htmlspecialchars($p->banner) ?>?v=<?= time() ?>');">
      <div class="slide-text">
        <h1><?= htmlspecialchars($p->nama) ?></h1>
        <p><?= htmlspecialchars($p->deskripsi) ?></p>
        <p><?= htmlspecialchars($p->alamat) ?></p>
        <a href="#about" class="btn-custom">Learn More</a>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<script>
// Auto slide fade
let slides = document.querySelectorAll('#slider .slide');
let current = 0;
const slideInterval = 5000; // ganti tiap 5 detik

setInterval(() => {
  slides[current].classList.remove('active');
  current = (current + 1) % slides.length;
  slides[current].classList.add('active');
}, slideInterval);
</script>