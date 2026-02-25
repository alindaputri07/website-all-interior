<?php   
$qsocial_media ="SELECT * FROM social_media LIMIT 3";
$resultsocial_media = mysqli_query($connect, $qsocial_media) or die(mysqli_error($connect));
?>


<style>
#footer {
    padding: 40px 0;
    background: #f8f8f8;
}

.social ul {
    padding: 0;
    margin: 0;
}

.social li {
    list-style: none;
    display: inline-block;
    margin: 0 10px;
}

/* Card Bulat */
.social li img {
    width: 60px;
    height: 60px;
    object-fit: cover;

    border-radius: 50%;          /* Membuat bulat */
    padding: 10px;
    background: #9DBE3C;         /* Warna background */
    
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transition: 0.3s;
}

/* Efek hover */
.social li img:hover {
    transform: scale(1.1);
    background: #7da32e;
}
</style>

<div id="footer">
  <div class="container text-center">
    
    <div class="social">
      <ul>
        <?php while ($item = $resultsocial_media->fetch_object()) : ?>
          <li>
            <a href="<?= htmlspecialchars($item->link) ?>" target="_blank">
              <img src="../storages/social_media/<?= htmlspecialchars($item->image) ?>" 
                   alt="social media">
            </a>
          </li>
        <?php endwhile; ?>
      </ul>
    </div>

    <div style="margin-top:20px;">
      <p> Alinda All Interior </p>
    </div>

  </div>
</div>