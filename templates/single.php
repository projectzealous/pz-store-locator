<?php
defined( 'ABSPATH' ) || exit;
  get_header();
  $pzstrloc_store = pzstrloc_current_store(get_the_ID());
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
          foreach( pzstrloc_get_settings() as $pzstrloc_key => $pzstrloc_val ):
            ?>
              <a href="<?php echo esc_url( $pzstrloc_val['url'] ); ?>"><?php echo esc_html( $pzstrloc_val['name'] ); ?></a>
            <?php
          endforeach;
        endif;
      ?>
    </div>
  </div>
  <div id="pzstrloc-store" class="pzstrloc-store-wrapper">
    <div class="pzstrloc-store-details">
      <?php if(!empty($pzstrloc_store[0]['img_url'])): ?>
        <img src="<?php echo esc_url( $pzstrloc_store[0]['img_url'] ); ?>" alt="<?php echo esc_attr( $pzstrloc_store[0]['title'] ); ?>" style="margin-bottom: 10px;" />
      <?php endif; ?>
      <h3><?php echo esc_html($pzstrloc_store[0]['title']); ?></h3>
      <?php if(!empty($pzstrloc_store[0]['address'])): ?>
        <p class="pzstrloc-detail address"><?php echo esc_html($pzstrloc_store[0]['address']); ?></p>
      <?php endif; ?>
      <?php if(!empty($pzstrloc_store[0]['phone'])): ?>
        <p class="pzstrloc-detail phone">Phone: <a href="<?php echo esc_url( 'tel:' . $pzstrloc_store[0]['phone'] ); ?>"><?php echo esc_html($pzstrloc_store[0]['phone']); ?></a></p>
      <?php endif; ?>
      <?php if(!empty($pzstrloc_store[0]['email'])): ?>
        <p class="pzstrloc-detail email">Email: <a href="<?php echo esc_url( 'mailto:' . $pzstrloc_store[0]['email'] ); ?>"><?php echo esc_html($pzstrloc_store[0]['email']); ?></a></p>
      <?php endif; ?>
      <a class="get-directions" target="_blank" href="<?php echo esc_url( 'https://www.google.com/maps/?q=' . rawurlencode( '"' . $pzstrloc_store[0]['address'] . '"' ) ); ?>">Get Directions Here</a>
      <?php if(!empty($pzstrloc_store[0]['time'])): ?>
        <div class="pzstrloc-store-hours">
          <h3>Store Hours</h3>
          <?php foreach($pzstrloc_store[0]['time'] as $pzstrloc_key => $pzstrloc_val): 
            $pzstrloc_available = get_post_meta( get_the_ID(), $pzstrloc_key.'_available', true ) ? 'Closed' : 'Open';
            ?>
            <div class="pzstrloc-hours-wrapper">
              <span class="pzstrloc-day"><?php echo esc_html( pzstrloc_store_timing()[ $pzstrloc_key ] . ': ' ); ?></span>
              <span class="pzstrloc-hour">
                <?php if($pzstrloc_available == 'Closed') : ?>
                  Closed
                <?php else: ?>
                  <?php echo esc_html( $pzstrloc_val[0]['time_start'] . ' - ' . $pzstrloc_val[0]['time_end'] ); ?></span>
                <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
    <div id="pzstrloc-map" style="width:100%;height:520px;">
      <p class="loading-image"><?php echo esc_html__('Loading...','pz-store-locator'); ?></p>
    </div>
  </div>
</main>
<?php pzstrloc_enqueue_map_scripts( $pzstrloc_store ); ?>
<?php
  get_footer();
?>