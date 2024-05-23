<div id="pzstrloc-store" class="pzstrloc-groupstores">
  <?php foreach($stores as $store): ?>
  <div class="pzstrloc-storedetails">
    <h5 class="pzstrloc-title"><a href="<?php echo $store['link']; ?>"><?php echo $store['title']; ?></a></h5>
    <?php if ( !empty($store['phone']) ): ?>
      <p class="pzstrloc-phone"><span class="dashicons dashicons-phone"></span> <a class="pzstrloc-phone-link" href="tel:<?php echo $store['phone']; ?>"><?php echo $store['phone']; ?></a></p>
    <?php endif; ?>
    <p class="pzstrloc-address"><span class="dashicons dashicons-location-alt"></span> <?php echo $store['address']; ?></p>
    <?php if ( !empty($store['email']) ): ?>
      <p class="pzstrloc-email"><span class="dashicons dashicons-email"></span> <a class="pzstrloc-email-link" href="mailto:<?php echo $store['email']; ?>"><?php echo $store['email']; ?></a></p>
    <?php endif; ?>
    <?php if ( !empty($store['time']) ): ?>
      <p class="pzstrloc-time"><span class="dashicons dashicons-clock"></span> Open now</p>
    <?php endif; ?>
    <?php if ( !empty($store['website']) ): ?>
      <p class="pzstrloc-website"><span class="dashicons dashicons-admin-site"></span> <?php echo $store['website']; ?></p>
    <?php endif; ?>
    <p class="pzstrloc-iframe">
      <iframe src='https://www.google.com/maps/?&amp;q="<?php echo urlencode($store['address']); ?>"&amp;output=embed' width="100%" height="155" style="border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </p>
  </div>
  <?php endforeach; ?>
</div>