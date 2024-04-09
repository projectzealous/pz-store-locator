<?php 
get_header();
$state  = get_queried_object()->name;
$stores =  pzstrloc_get_stores_data( true, $state );
?>

<main class="pzstrloc-main-wrapper">
  <?php include_once PZSTRLOC_PATH . 'templates/stores.php'; ?>
</main>

<?php get_footer(); ?>