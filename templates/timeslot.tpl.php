<div class="time_schedule_wrapper mt-4">
    <h3><?php echo esc_html('Scheduled Time', 'pz-store-locator'); ?></h3>
    <table class="table table-bordered table-striped" style="width: 100%;">
        <thead class="thead-dark">
            <tr>
                <th><?php echo esc_html('Day', 'pz-store-locator'); ?></th>
                <th><?php echo esc_html('Availability', 'pz-store-locator'); ?></th>
                <th><?php echo esc_html('Time', 'pz-store-locator'); ?></th>
                <th>&nbsp;</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ( pzstrloc_store_timing() as $key => $time ): ?> 
                <tr class="repeater">
                    <th><?php echo $time; ?></th>
                    <td>
                        <input type="checkbox" class="close-checkbox" name="<?php echo esc_attr($key); ?>_available" value="1" <?php checked( get_post_meta( $post->ID, $key.'_available', true ), '1' ); ?> />   
                        <label for="<?php echo esc_attr($key); ?>_available"><?php echo esc_html('Close', 'pz-store-locator'); ?></label> 
                    </td>
                    <td>
                        <div class="container" data-repeater-list="<?php echo esc_attr($key); ?>_time" >
                            <?php
                                $time_slots = get_post_meta( $post->ID, $key.'_time', true );
                                $time_slots = $time_slots ? $time_slots : array( array( 'time_start' => '', 'time_end' => '') );
                            ?>
                            <?php foreach ($time_slots as $time): ?>
                                
                                <div class="row" data-repeater-item data-key-data="<?php echo $key; ?>">
                                    <div class="col">
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                            <div class="input-group-text"><span class="dashicons dashicons-clock"></span></div>
                                            </div>
                                            <input type="text" class="form-control form-control-sm pzstrloc_timepicker" name="time_start" id="inlineTimeStartInput" placeholder="<?php echo esc_html('Time Start', 'pz-store-locator'); ?>" value="<?php echo $time['time_start']; ?>">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text"><span class="dashicons dashicons-clock"></span></div>
                                            </div>
                                            <input type="text" class="form-control form-control-sm pzstrloc_timepicker" name="time_end" id="inlineTimeEndInput" placeholder="<?php echo esc_html('Time End', 'pz-store-locator'); ?>" value="<?php echo $time['time_end']; ?>">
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
                        <span style="cursor:pointer" data-repeater-create class="dashicons dashicons-plus-alt2 text-primary mb-2" data-key-data="<?php echo $key; ?>"></span>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<script>
jQuery(document).ready(function($){

    function toggleDayRows(checkbox){
        var name      = $(checkbox).attr('name'); // monday_available
        var key       = name.replace('_available',''); // monday
        var isChecked = $(checkbox).is(':checked');

        // Find all repeater items with same key
        var $rows = $('[data-key-data="'+key+'"]');

        if(isChecked){
            $rows.hide();
        } else {
            $rows.show();
        }
    }

    // On page load (important for saved state)
    $('.close-checkbox').each(function(){
        toggleDayRows(this);
    });

    // On click
    $(document).on('change', '.close-checkbox', function(){
        toggleDayRows(this);
    });

});
</script>
