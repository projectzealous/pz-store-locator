jQuery( document ).ready( function( $ ){

    const timepickerInit = () => {
        $('.pzstrloc_timepicker').daterangepicker({
            singleDatePicker: true,
            timePicker : true,
            timePicker24Hour : false,
            timePickerIncrement : 1,
            locale : {
                format : 'hh:mm A'
            }
    
        }).on('show.daterangepicker', function (ev, picker) {
            picker.container.addClass('_time_only');                            
        });
    }

    timepickerInit();
    
    $('.repeater').repeater({
        show: function () {
            $(this).slideDown();
            $(this).find('input').prop('required', true);
            timepickerInit()
        },
        hide: function (deleteElement) {
            if(confirm(pzstrlocAJAXHanlder.delElementMessage)) {
                $(this).slideUp(deleteElement);
            }
        },
        ready: function (setIndexes) {

        }
    });

});

// Store hours: hide a day's time slots when it is marked as closed.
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
