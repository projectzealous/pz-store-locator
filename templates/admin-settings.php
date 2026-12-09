<?php defined( 'ABSPATH' ) || exit; ?>
<h1><?php esc_html_e( 'Settings', 'pz-store-locator' ); ?></h1>
<form method="POST" action="options.php">
  <?php settings_fields( 'pzstrloc_settings_group' ); ?>
  <?php do_settings_sections( 'pzstrloc_settings_group' ); ?>
  <div class="container ms-0 mt-3">
    <table class="table table-bordered table-striped">
      <thead class="thead-dark">
        <tr>
          <th><?php echo esc_html__('Store Locations by State', 'pz-store-locator'); ?></th>
          <th>&nbsp;</th>
        </tr>
      </thead>
      <tbody>
        <tr class="repeater">
          <?php $pzstrloc_datas = !empty(pzstrloc_get_settings()) ? pzstrloc_get_settings() : array( array( 'name' => '', 'url' => '' ) ); ?>
          <td data-repeater-list="pzstrloc_settings">
            <?php foreach ($pzstrloc_datas as $pzstrloc_data): ?>
              <div class="row gx-3 align-items-center" data-repeater-item>
                <div class="col-5 mb-2">
                  <input type="text" class="form-control form-control-sm" name="name" id="name" placeholder="<?php echo esc_html__('Name', 'pz-store-locator'); ?>" value="<?php echo esc_attr( $pzstrloc_data['name'] ); ?>">
                </div>
                <div class="col-5 mb-2">
                  <div class="input-group">
                    <input type="text" class="form-control form-control-sm" name="url" id="url" placeholder="<?php echo esc_html__('URL', 'pz-store-locator'); ?>" value="<?php echo esc_url( $pzstrloc_data['url'] ); ?>">
                    <div class="input-group-text text-danger"><span style="cursor:pointer" data-repeater-delete class="dashicons dashicons-minus"></span></div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </td>
          <td style="text-align: center; vertical-align: bottom;">
            <span style="cursor:pointer" data-repeater-create class="dashicons dashicons-plus-alt2 text-primary mb-2"></span>
          </td>
        </tr>
      </tbody>
    </table>
    <input class="primary button-primary" type="submit" name="submit" value="<?php esc_html_e('Save Settings', 'pz-store-locator' ); ?>" />
  </div>
</form>