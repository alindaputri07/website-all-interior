<?php   
$qkatalog ="SELECT * FROM katalog LIMIT 3";
$resultkatalog = mysqli_query($connect, $qkatalog) or die(mysqli_error($connect));
?>
<div id="services">
  <div class="container">
    <?php while ($item = $resultkatalog->fetch_object()) : ?>
    <div class="col-md-10 col-md-offset-1 section-title text-center">
      <h2>Our Services</h2>
      <hr>
      <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit duis sed dapibus leonec.</p>
    </div>
    <div class="row">
      <div class="col-xs-12 col-sm-4 service"> <img src="../storages/katalog/<?= htmlspecialchars($item->image) ?>" class="img-responsive" alt="Project Title">
        <h3><?= htmlspecialchars($item->tanggal) ?></h3>
        <p><?= htmlspecialchars($item->nama) ?></p>
        <p><?= htmlspecialchars($item->deskripsi) ?></p>
      </div>
    </div>
  </div>
</div>
<?php endwhile; ?>