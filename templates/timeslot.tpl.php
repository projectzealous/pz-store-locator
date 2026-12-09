<?php defined( 'ABSPATH' ) || exit; ?>
<div class="time_schedule_wrapper mt-4">
    <h3><?php echo esc_html__('Scheduled Time', 'pz-store-locator'); ?></h3>
    <table class="table table-bordered table-striped" style="width: 100%;">
        <thead class="thead-dark">
            <tr>
                <th><?php echo esc_html__('Day', 'pz-store-locator'); ?></th>
                <th><?php echo esc_html__('Availability', 'pz-store-locator'); ?></th>
                <th><?php echo esc_html__('Time', 'pz-store-locator'); ?></th>
                <th>&nbsp;</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ( pzstrloc_store_timing() as $pzstrloc_key => $pzstrloc_time ): ?> 
                <tr class="repeater">
                    <th><?php echo esc_html( $pzstrloc_time ); ?></th>
                    <td>
                        <input type="checkbox" class="close-checkbox" name="<?php echo esc_attr($pzstrloc_key); ?>_available" value="1" <?php checked( get_post_meta( $post->ID, $pzstrloc_key.'_available', true ), '1' ); ?> />   
                        <label for="<?php echo esc_attr($pzstrloc_key); ?>_available"><?php echo esc_html__('Close', 'pz-store-locator'); ?></label> 
                    </td>
                    <td>
                        <div class="container" data-repeater-list="<?php echo esc_attr($pzstrloc_key); ?>_time" >
                            <?php
                                $pzstrloc_time_slots = get_post_meta( $post->ID, $pzstrloc_key.'_time', true );
                                $pzstrloc_time_slots = $pzstrloc_time_slots ? $pzstrloc_time_slots : array( array( 'time_start' => '', 'time_end' => '') );
                            ?>
                            <?php foreach ($pzstrloc_time_slots as $pzstrloc_time): ?>
                                
                                <div class="row" data-repeater-item data-key-data="<?php echo esc_attr( $pzstrloc_key ); ?>">
                                    <div class="col">
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                            <div class="input-group-text"><span class="dashicons dashicons-clock"></span></div>
                                            </div>
                                            <input type="text" class="form-control form-control-sm pzstrloc_timepicker" name="time_start" id="inlineTimeStartInput" placeholder="<?php echo esc_html__('Time Start', 'pz-store-locator'); ?>" value="<?php echo esc_attr( $pzstrloc_time['time_start'] ); ?>">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text"><span class="dashicons dashicons-clock"></span></div>
                                            </div>
                                            <input type="text" class="form-control form-control-sm pzstrloc_timepicker" name="time_end" id="inlineTimeEndInput" placeholder="<?php echo esc_html__('Time End', 'pz-store-locator'); ?>" value="<?php echo esc_attr( $pzstrloc_time['time_end'] ); ?>">
                                            <div class="input-group-append">
                                                <div class="input-group-text text-danger"><span style="cursor:pointer" data-repeater-delete class="dashicons dashicons-minus"></span></div>
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>

                            <?php endforeach; ?>
                        </div>
                    </td>
                    <td style="text-align: center; vertical-align: bottom;">
                        <span style="cursor:pointer" data-repeater-create class="dashicons dashicons-plus-alt2 text-primary mb-2" data-key-data="<?php echo esc_attr( $pzstrloc_key ); ?>"></span>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
