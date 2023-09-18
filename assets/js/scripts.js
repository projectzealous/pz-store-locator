jQuery( document ).ready( function( $ ){
    console.log('READY...');
    $('.pzstrloc_timepicker').daterangepicker({
        timePicker : true,
        timePicker24Hour : false,
        timePickerIncrement : 1,
        locale : {
            format : 'hh:mm A'
        }
    }).on('show.daterangepicker', function(ev, picker) {
        picker.container.find(".calendar-table").hide();
    }).on('showCalendar.daterangepicker', function(ev, picker){
       picker.container.find('.calendar-table').remove();
    });
});