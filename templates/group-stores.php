<div class="pzstrloc-groupstores">
  <?php
    // echo '<pre>';
    // print_r($stores);
    // echo '</pre>';
  ?>
  <?php foreach($stores as $store): ?>
  <div class="pzstrloc-storedetails">
    <h5 class="pzstrloc-title"><?php echo $store['title']; ?></h5>
    <?php if ( !empty($store['phone']) ): ?>
      <p class="pzstrloc-phone"><span class="dashicons dashicons-phone"></span> <a class="pzstrloc-phone-link" href="tel:<?php echo $store['phone']; ?>"><?php echo $store['phone']; ?></a></p>
    <?php endif; ?>
    <p class="pzstrloc-address"><span class="dashicons dashicons-location-alt"></span> <?php echo $store['address']; ?></p>
    <?php if ( !empty($store['time']) ): ?>
      <p class="pzstrloc-time"><span class="dashicons dashicons-clock"></span> Open now</p>
    <?php endif; ?>
    <?php if ( !empty($store['website']) ): ?>
      <p class="pzstrloc-website"><span class="dashicons dashicons-admin-site"></span> <?php echo $store['website']; ?></p>
    <?php endif; ?>
    <?php if ( !empty($store['maplink']) ): ?>
      <p class="pzstrloc-iframe"><?php echo $store['maplink']; ?></p>
    <?php endif; ?>
  </div>
  <?php endforeach; ?>
</div>