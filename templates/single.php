<?php 
  get_header();
  $store = pzstrloc_current_store(get_the_ID());
?>
<main class="pzstrloc-single-main">
  <div class="pzstrloc-single-wrapper">
    <div class="pzstrloc-inputgroup">
      <div class="pzstrloc-search-wrapper">
        <div class="search-input-wrapper">
          <input type="text" class="pzstrloc-input-address" id="pzstrloc-input-address" placeholder="Enter an address or zipcode" aria-label="Enter an address or zipcode">
          <div id="search-result-wrapper" class="search-result-wrapper"></div>
        </div>
        <button class="pzstrloc-btn" id="pzstrloc-current"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M444.5 3.5L28.7 195.4c-48 22.4-32 92.8 19.2 92.8h175.9v175.9c0 51.2 70.4 67.2 92.8 19.2l191.9-415.8c16-38.4-25.6-80-64-64z"/></svg></button>
      </div>
    </div>
    <div class="pzstrloc-states">
      <?php 
        if(!empty(pzstrloc_get_settings())):
          foreach( pzstrloc_get_settings() as $key => $val ):
            ?>
              <a href="<?php echo $val['url'];?>"><?php echo $val['name']; ?></a>
            <?php
          endforeach;
        endif;
      ?>
    </div>
  </div>
  <div id="pzstrloc-store" class="pzstrloc-store-wrapper">
    <div class="pzstrloc-store-details">
      <?php if(!empty($store[0]['img_url'])): ?>
        <img src="<?php echo esc_url( $store[0]['img_url'] ); ?>" alt="<?php echo esc_attr( $store[0]['title'] ); ?>" style="margin-bottom: 10px;" />
      <?php endif; ?>
      <h3><?php echo esc_html($store[0]['title']); ?></h3>
      <?php if(!empty($store[0]['address'])): ?>
        <p class="pzstrloc-detail address"><?php echo esc_html($store[0]['address']); ?></p>
      <?php endif; ?>
      <?php if(!empty($store[0]['phone'])): ?>
        <p class="pzstrloc-detail phone">Phone: <a href="tel:<?php echo esc_html($store[0]['phone']); ?>"><?php echo esc_html($store[0]['phone']); ?></a></p>
      <?php endif; ?>
      <?php if(!empty($store[0]['email'])): ?>
        <p class="pzstrloc-detail email">Email: <a href="mailto:<?php echo esc_html($store[0]['email']); ?>"><?php echo esc_html($store[0]['email']); ?></a></p>
      <?php endif; ?>
      <a class="get-directions" target="_blank" href='https://www.google.com/maps/?&amp;q="<?php echo urlencode($store[0]['address']); ?>"'>Get Directions Here</a>
      <?php if(!empty($store[0]['time'])): ?>
        <div class="pzstrloc-store-hours">
          <h3>Store Hours</h3>
          <?php foreach($store[0]['time'] as $key => $val): 
            $available = get_post_meta( get_the_ID(), $key.'_available', true ) ? 'Closed' : 'Open';
            ?>
            <div class="pzstrloc-hours-wrapper">
              <span class="pzstrloc-day"><?php echo pzstrloc_store_timing()[$key] .': '; ?></span>
              <span class="pzstrloc-hour">
                <?php if($available == 'Closed') : ?>
                  Closed
                <?php else: ?>
                  <?php echo $val[0]['time_start'] .' - '. $val[0]['time_end']; ?></span>
                <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
    <div id="pzstrloc-map" style="width:100%;height:520px;">
      <p class="loading-image"><?php echo esc_html('Loading...','pz-store-locator'); ?></p>
    </div>
  </div>
</main>
<script src="<?php echo esc_url( PZSTRLOC_URL.'assets/js/leaflet.js' ); ?>"></script>
<script src="<?php echo esc_url( PZSTRLOC_URL.'assets/js/geosearch.js' ); ?>"></script>
<script>
  const timeMap       = <?php echo wp_json_encode( pzstrloc_store_timing() ); ?>;
  const storesData    = <?php echo wp_json_encode( $store ); ?>;
  const ajaxURL       = "<?php echo admin_url( 'admin-ajax.php' ); ?>";
  const security      = "<?php echo wp_create_nonce( 'catsy-ajax-nonce' ); ?>";
  const mapIcon       = L.icon({
    iconUrl: "<?php echo esc_url( PZSTRLOC_URL.'assets/images/ais-marker.png' ); ?>"
  });
  const defaultIcon   = L.icon({
    iconUrl: "<?php echo esc_url( PZSTRLOC_URL.'assets/images/marker.png' ); ?>"
  });
</script>
<script src="<?php echo esc_url( PZSTRLOC_URL.'assets/js/map-scripts.js' ); ?>"></script>
<?php
  get_footer();
?>