<div id="pzstrloc-map-wrapper">
  <div class="pzstrloc-wrapper">
    <h1 class="pzstrloc-entry-title"><?php echo esc_html( 'Store Locator' ); ?><?php echo !empty($state) ? '<span> | '.$state.'</span>' : ''; ?></h1>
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
  <div class="pzstrloc-inputgroup">
    <div class="pzstrloc-search-wrapper">
      <div class="search-input-wrapper">
        <input type="text" class="pzstrloc-input-address" id="pzstrloc-input-address" placeholder="Enter an address or zipcode" aria-label="Enter an address or zipcode">
        <div id="search-result-wrapper" class="search-result-wrapper"></div>
      </div>
      <button class="pzstrloc-btn" id="pzstrloc-current"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M444.5 3.5L28.7 195.4c-48 22.4-32 92.8 19.2 92.8h175.9v175.9c0 51.2 70.4 67.2 92.8 19.2l191.9-415.8c16-38.4-25.6-80-64-64z"/></svg></button>
    </div>
    <select id="pzstrloc-miles" class="pzstrloc-miles">
      <?php 
        foreach( pzstrloc_miles() as $mile_key => $mile_val ):
          ?>
            <option value="<?php echo $mile_key;?>" <?php selected( '30', $mile_key ) ?>><?php echo $mile_val; ?></option>
          <?php
        endforeach;
      ?>
    </select>
  </div>
  <?php if( empty($stores) ): ?>
      <h2 class="error"><?php echo esc_html('No store found!','pz-store-locator'); ?></h2>
  <?php else: ?>
    <div id="pzstrloc-map" style="width:100%;height:520px;">
      <p class="loading-image"><?php echo esc_html('Loading...','pz-store-locator'); ?></p>
    </div>
    <?php // if(!empty($state)): ?>
      <?php include PZSTRLOC_PATH . 'templates/group-stores.php'; ?>
    <?php // endif; ?>
  <?php endif; ?>
</div>
<?php if( !empty($stores) ): ?>
  <script src="<?php echo esc_url( PZSTRLOC_URL.'assets/js/leaflet.js' ); ?>"></script>
  <script src="<?php echo esc_url( PZSTRLOC_URL.'assets/js/geosearch.js' ); ?>"></script>
  <script>
    const timeMap       = <?php echo wp_json_encode( pzstrloc_store_timing() ); ?>;
    const storesData    = <?php echo wp_json_encode( $stores ); ?>;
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
<?php endif; ?>