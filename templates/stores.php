<?php defined( 'ABSPATH' ) || exit; ?>
<div id="pzstrloc-map-wrapper">
  <div class="pzstrloc-wrapper">
    <h1 class="pzstrloc-entry-title"><?php esc_html_e( 'Store Locator', 'pz-store-locator' ); ?><?php if ( ! empty( $state ) ) : ?><span> | <?php echo esc_html( $state ); ?></span><?php endif; ?></h1>
    <div class="pzstrloc-states">
      <?php 
        if(!empty(pzstrloc_get_settings())):
          foreach( pzstrloc_get_settings() as $pzstrloc_key => $pzstrloc_val ):
            ?>
              <a href="<?php echo esc_url( $pzstrloc_val['url'] ); ?>"><?php echo esc_html( $pzstrloc_val['name'] ); ?></a>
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
        foreach( pzstrloc_miles() as $pzstrloc_mile_key => $pzstrloc_mile_val ):
          ?>
            <option value="<?php echo esc_attr( $pzstrloc_mile_key ); ?>" <?php selected( '30', $pzstrloc_mile_key ); ?>><?php echo esc_html( $pzstrloc_mile_val ); ?></option>
          <?php
        endforeach;
      ?>
    </select>
  </div>
  <?php if( empty($stores) ): ?>
      <h2 class="error"><?php echo esc_html__('No store found!','pz-store-locator'); ?></h2>
  <?php else: ?>
    <div id="pzstrloc-map" style="width:100%;height:520px;">
      <p class="loading-image"><?php echo esc_html__('Loading...','pz-store-locator'); ?></p>
    </div>
    <?php // if(!empty($state)): ?>
      <?php include PZSTRLOC_PATH . 'templates/group-stores.php'; ?>
    <?php // endif; ?>
  <?php endif; ?>
</div>
<?php if( !empty($stores) ): ?>
  <?php pzstrloc_enqueue_map_scripts( $stores ); ?>
<?php endif; ?>