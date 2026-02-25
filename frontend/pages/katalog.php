<?php   
$qkatalog ="SELECT * FROM katalog LIMIT 6";
$resultkatalog = mysqli_query($connect, $qkatalog) or die(mysqli_error($connect));
?>

<div id="services">
  <div class="container">

    <!-- Title hanya sekali -->
    <div class="col-md-10 col-md-offset-1 section-title text-center">
      <h2>Portfolio Kami</h2>
    </div>

    <div class="row">
      <?php while ($item = $resultkatalog->fetch_object()) : ?>
        
        <div class="col-xs-12 col-sm-4 service text-center">
          <img src="../storages/katalog/<?= htmlspecialchars($item->image) ?>" 
               class="img-responsive center-block" 
               alt="Project Title">

          <h3><?= htmlspecialchars($item->nama) ?></h3>
          <p><?= htmlspecialchars($item->deskripsi) ?></p>
          <p><?= htmlspecialchars($item->tanggal) ?></p>
        </div>

      <?php endwhile; ?>
    </div>

  </div>
</div>