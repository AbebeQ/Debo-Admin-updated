import $ from "jquery";
 import {initdateTimePicker,cleanDateTimePicker} from '@holema/h2datetimepicker';

var reload = '';

// function initScheduling() {
//     initdateTimePicker('#schedulePickr')

//     var $ele = document.getElementById('scheduleAppendBtn');
//     if ($ele === null){
//         return;
//     }
//     $ele.parentNode.querySelector('.input-group').appendChild($ele);
//     $('.addSchedule').click(function (e) {
//         e.preventDefault();

//         var $date = $('#schedulePickr').val();
//         reload = $(this).data('reload');
//         if($date != ''){
//             $.post($(this).data('url'), {date: $date}, function (data) {
//                 if (data.error == false) {
//                     $('#scheduleSlots').load(reload + ' #slot', function () {
//                         initRemove();
//                         cleanDateTimePicker(document.getElementById('schedulePickr'))
//                     })

//                 }
//             });
//         }

//     })
//     initRemove();
// }



// function initScheduling() {
//     // Initialize the date/time picker for all elements with the class 'schedule-picker'
//     initdateTimePicker('.schedule-picker');

//     var $ele = document.getElementById('scheduleAppendBtn');
//     if ($ele === null){
//         return;
//     }
//     $ele.parentNode.querySelector('.input-group').appendChild($ele);

//     $('.addSchedule').click(function (e) {
//         e.preventDefault();

//         // Find the value of the input field with the class 'schedule-picker'
//         var $date = $ele.parentNode.querySelector('.schedule-picker').value;
//         reload = $(this).data('reload');

//         if ($date !== '') {
//             $.post($(this).data('url'), { date: $date }, function (data) {
//                 if (data.error == false) {
//                     $('#scheduleSlots').load(reload + ' #slot', function () {
//                         initRemove();
//                         // Clean the input field with the class 'schedule-picker'
//                         cleanDateTimePicker($ele.parentNode.querySelector('.schedule-picker'));
//                     });
//                 }
//             });
//         }
//     });

//     initRemove();
// }



function initScheduling() {
    // Find the input[type="datetime-local"] within the same input-group
    var $ele = document.getElementById('scheduleAppendBtn');
    if ($ele === null) {
        return;
    }

    // Traverse to find the datetime-local input in the parent container
    var $inputField = $ele.parentNode.querySelector('input[type="datetime-local"]');

    // If you're using a custom date-time picker, ensure it's working correctly
    // If not, you can comment this out:
    // initdateTimePicker($inputField);

    $('.addSchedule').click(function (e) {
        e.preventDefault();

        // Debugging: Log the date-time value to ensure it's being captured
        console.log('Button clicked');
        console.log('Selected Date and Time: ' + $inputField.value);

        var $date = $inputField.value; // Get the value of the datetime input
        reload = $(this).data('reload');

        if ($date !== '') {
            $.post($(this).data('url'), { date: $date }, function (data) {
                // Debugging: Log the server response to check for any issues
                console.log('Server response:', data);

                if (data.error === false) {
                    $('#scheduleSlots').load(reload + ' #slot', function () {
                        initRemove();
                        cleanDateTimePicker($inputField); // Clear the value after submission
                    });
                } else {
                    // Debugging: Log error handling
                    console.log('Error:', data.error);
                }
            });
        } else {
            // Debugging: If the date is not selected, log this
            console.log('No date selected.');
        }
    });

    initRemove();
}






function initRemove() {
    $('.removeSchedule').click(function (e) {
        e.preventDefault();
        reload = $(this).data('reload');
        $.ajax({
            url: $(this).data('url'),
            type: 'DELETE',
            success: function (data) {
                if (data.error == false) {
                    $('#scheduleSlots').load(reload + ' #slot', function () {
                            initRemove();
                        }
                    )
                }
            }
        });
    })
}

function initSchedulePublic() {
    $('.scheduleSelect').click(function (e) {
        e.preventDefault();
        var $schedule = $(this).data('schedule');
        var $user = $(this).data('uid');
        var $type = $(this).data('type');
        var $url = $(this).data('url');
        var eleClicked = this;
        $.post($url, {user: $user, type: $type, time: $schedule}, function (data) {
            snackbar(data.text,data.color);
            var allEle = eleClicked.closest('.row').querySelectorAll('.scheduleSelect');
            allEle.forEach(function (ele) {
                var typ = ele.dataset.type;
                if (typ == 0){
                    ele.classList.remove('btn-success');
                    ele.classList.add('btn-outline-success')
                    if (eleClicked === ele){
                        ele.classList.add('btn-success');
                        ele.classList.remove('btn-outline-success')
                    }
                }else if (typ == 1){
                    ele.classList.remove('btn-danger');
                    ele.classList.add('btn-outline-danger')
                    if (eleClicked === ele){
                        ele.classList.add('btn-danger');
                        ele.classList.remove('btn-outline-danger')
                    }
                }else if (typ == 2){
                    ele.classList.remove('btn-warning');
                    ele.classList.add('btn-outline-warning')
                    if (eleClicked === ele){
                        ele.classList.add('btn-warning');
                        ele.classList.remove('btn-outline-warning')
                    }
                }

            })
        })
    })
}

function snackbar($text,$color) {
    $('#snackbar').text($text).removeClass('bg-danger').removeClass('bg-success').addClass('show').addClass('bg-'+$color).removeClass('d-none');
    setTimeout(function () {
        $('#snackbar').removeClass('show').addClass('d-none');
    }, 3000);

}

export {initScheduling, initSchedulePublic};
