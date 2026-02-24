<?php   
$qsocial_media ="SELECT * FROM social_media LIMIT 3";
$resultsocial_media = mysqli_query($connect, $qsocial_media) or die(mysqli_error($connect));
?>
<div id="footer">
  <div class="container text-center">
    <div class="social">
        <?php while ($item = $resultsocial_media->fetch_object()) : ?>
      <ul>
        <li><img src="../storages/social_media/<?= htmlspecialchars($item->image) ?>" alt="<?= htmlspecialchars($item->link) ?>"></li>
      </ul>
    </div>
    <div>
      <p>&copy; NEST. All rights reserved. Designed by <a href="../nest-master/http://www.templatewire.com" rel="nofollow">TemplateWire</a></p>
    </div>
  </div>
</div>
<?php endwhile; ?>