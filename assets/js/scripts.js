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

    console.table($('.repeater').repeaterVal());
});