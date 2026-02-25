<?php
$qprofile ="SELECT * FROM profile LIMIT 1";
$resultprofile = mysqli_query($connect, $qprofile) or die(mysqli_error($connect));
?>

<style>
#about {
    padding: 60px 0;
}

.card-about {
    margin-bottom: 40px;
}

/* Wrapper background hijau */
.image-wrapper {
    background: #9DBE3C; /* warna hijau seperti contoh */
    padding: 20px;
    border-top-left-radius: 150px;
    border-bottom-right-radius: 150px;
    display: inline-block;
}

/* Gambar portrait */
#about img {
    width: 100%;
    max-width: 350px;
    aspect-ratio: 3 / 4;   /* portrait */
    object-fit: cover;

    border-top-left-radius: 120px;
    border-bottom-right-radius: 120px;

    display: block;
}

/* Text styling */
.about-text h3 {
    font-size: 20px;
    margin-bottom: 15px;
}

.about-text p {
    font-size: 15px;
    line-height: 1.6;
}
</style>

<!-- About Section -->
<div id="about">
  <div class="container">
    <?php while ($item = $resultprofile->fetch_object()) : ?>

    <div class="card-about">
      <div class="row">

        <!-- Image -->
        <div class="col-xs-12 col-md-6 text-center">
          <div class="image-wrapper">
            <img src="../storages/profile/<?= htmlspecialchars($item->banner) ?>" 
                 alt="Project Image">
          </div>
        </div>

        <!-- Text -->
        <div class="col-xs-12 col-md-6">
          <div class="about-text">
            <h3><?= htmlspecialchars($item->nama) ?></h3>
            <p><?= htmlspecialchars($item->deskripsi) ?></p>
            <h3><?= htmlspecialchars($item->alamat) ?></h3>
          </div>
        </div>

      </div>
    </div>

    <?php endwhile; ?>
  </div>
</div>