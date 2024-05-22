<?php 
  get_header();
?>
<main>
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
</main>
<?php
  get_footer();
?>