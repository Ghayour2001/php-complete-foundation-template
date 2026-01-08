$(document).ready(function() {
    //--------- Only number function for inputs START------------
    $('.isDecimalNumber').on('input', function() {
        let value = $(this).val();

        const regex = /^\d*(\.\d{0,3})?$/; // Allow digits with up to two decimals

        // Check if the value matches the regex
        if (!regex.test(value)) {
            $(this).val(value.slice(0, -1));
        }
    });
    //--------- Only number function for inputs END------------
});



    

function msg(response) {
    // Ensure response is an object
    if (typeof response === "string") 
    {
        response = JSON.parse(response);
    }

    var msgtype = response.msgtype;
    var messagetext = response.messagetext;

    customMsg(msgtype, messagetext);
}


function customMsg(msgtype, msgtext) 
{
    toastr.options = {
        "debug": false,
        "newestOnTop": false,
        "positionClass": "toast-top-right",
        "closeButton": true,
        "toastClass": "animated fadeInDown",
    };
    if (msgtype == 1) {
        toastr.info(msgtext);
    } else if (msgtype == 2) {
        toastr.success(msgtext);
    } else if (msgtype == 3) {
        toastr.warning(msgtext);
    } else if (msgtype == 4) {
        toastr.error(msgtext);
    }
}


// ---------Gobalized crud coustum functions start-------
// function saveAjaxData(formID = '', actionUrl = '', loadOn = '', method = 'post') 
// {
//     //$("#mainDivtab").html('<div class="image-wrapper"><img class="text-center" src="/admin-assets/img/loader.gif" alt="Loading..."></div>');
//     $('.errorclass').html('');
//     //var formData = $("#" + formID).serialize();
//     var formData = new FormData(document.getElementById(formID));
//     var url = actionUrl;
//     ovarlay(1); //show loader
//     $.ajax({
//         url: url,
//         method: method,
//         data: formData,
//         dataType: 'json',
//         headers: {
//             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // CSRF token
//         },
//         processData: false, // Important: Prevent jQuery from automatically transforming the data into a query string
//         contentType: false, // Important: Set content type to false to let the browser set it
//         success: function(serverResponse) {
//            // console.log(serverResponse);
//             msg(serverResponse);

//             if(serverResponse.msgtype !=4)
//             {
//                 if ((loadOn != '')) {
//                     selectTab(loadOn);
//                 }
//             }    
            

//             ovarlay(0); //hide loader
//         },
//         error: function(error, exception) {
//             if (error.status == 422) {
//                 ovarlay(0); //hide loader
//                 var errors = error.responseJSON.errors;
//                 $('.errorclass').html('');
//                 var customMsgCalled = 0;
//                 for (var field in errors) {
//                     $('#' + field + '-error').html(errors[field][0]);
//                     if (customMsgCalled == 0 && errors[field][0].length > 0) {
//                         customMsg(4, errors[field][0]);
//                         customMsgCalled = 1;
//                     }
//                 }
//             } else {
//                 ovarlay(0); //hide loader
//                 if ((loadOn != '')) {
//                     selectTab(loadOn);
//                 }
//                 //console.log("Something went wrong");
//             }
//         }
//     });
// }

function saveAjaxData(formID = '', actionUrl = '', loadOn = '', method = 'post', callback = null) 
{

    $('.errorclass').html('');
    var formData = new FormData(document.getElementById(formID));

    var csrfToken = $('meta[name="csrf-token"]').attr('content');
    formData.append('csrf_token', csrfToken);

    ovarlay(1); // show loader

    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        dataType: 'json',
        // headers: {
        //     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        // },
        processData: false,
        contentType: false,
        success: function(serverResponse) 
        {
            msg(serverResponse);

            if (serverResponse.msgtype != 4 && loadOn != '') 
            {
                selectTab(loadOn);
            }

            ovarlay(0);

            // ✅ Call the callback if provided
            if (typeof callback === "function") 
            {
                callback(serverResponse);
            }
        },
        error: function(error, exception) 
        {
            ovarlay(0);
            if (error.status == 422) 
            {
                var errors = error.responseJSON.errors;
                $('.errorclass').html('');
                var customMsgCalled = 0;
                for (var field in errors) 
                {
                    $('#' + field + '-error').html(errors[field][0]);
                    if (customMsgCalled == 0 && errors[field][0].length > 0) 
                    {
                        customMsg(4, errors[field][0]);
                        customMsgCalled = 1;
                    }
                }
            } 
            else if (loadOn != '') 
            {
                selectTab(loadOn);
            }

            // ✅ Callback with error response if needed
            if (typeof callback === "function") 
            {
                callback({ msgtype: 4, messagetext: "Something went wrong" });
            }
        }
    });
}

function deleteRecord(deleteURL, recordID = '', redirectURL = '') 
{
    var isSingle = 'single';
    if (recordID == '') 
    {
        var idsArray = [];
        $("#checkboxid:checked").each(function() 
        {
            idsArray.push($(this).val());
        });
        if (idsArray < 1) 
        {
            customMsg(3, "Check Atleast One");
            return false;
        }
        recordID = idsArray.join(', ');
        isSingle = 'multiple';
    }
    Swal.fire({
        title: 'Confirm Deletion',
        text: 'Are you sure you want to delete this record?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
        customClass: {
            confirmButton: 'btn-sm',
            cancelButton: 'btn-sm'
        },
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: deleteURL,
                type: "DELETE",
                data: { recordID, isSingle },
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // CSRF token
                },
                success: function(response) {
                    msg(response);
                    if (redirectURL != '') {
                        selectTab(redirectURL);
                    }
                }
            });
        }
    });
}

$('.checkboxid').click(function(e) {
    if ($('.checkboxid:checked').length > 0) {
        $('.btn-delete-multiple').removeClass('btn-secondary').addClass('btn-danger');
    } else {
        $('.btn-delete-multiple').addClass('btn-secondary').removeClass('btn-danger');
    }
});

function ovarlay(isShow = 0) {
    // alert(isShow)
    if (isShow == 1) {
        // $('.btnOverlay button').hide();btnOverlay
        $('.saveBtn').hide();
        $('.btnOverlay').show();
    } else {
        $('.saveBtn').show();
        $('.btnOverlay').hide();
    }
}
function updateStatus(url, data, loadOn='',isAllow = 0) {
 
    // alert(123);
    var isDisabled  =   $('.completeStatusBtn').attr('disabled');
    if(isDisabled == 'disabled')
    {
        return false;
    }
    Swal.fire({
        title: 'Confirm',
        text: 'Are you sure?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes!',
        cancelButtonText: 'Cancel',
        customClass: {
            confirmButton: 'btn-sm',
            cancelButton: 'btn-sm'
        },
    }).then((result) => {
        if (result.isConfirmed) {
            mainLoader('show'); // Show loader
            
            $.ajax({
                url: url,
                type: 'POST',
                data: JSON.stringify(data), // Serialize data as JSON
                contentType: 'application/json', // Set content type to JSON
                dataType: 'json', // Expect a JSON response
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // CSRF token
                },
                success: function(response) {
                    msg(response); // Display success message
                    
                    if (loadOn != '' && response) {
                        selectTab(loadOn); // Perform post-success actions if required
                        if(isAllow == 1)
                        {
                            $('.triggerclickonstatuscomplete').trigger('click');
                        }
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error); // Log error for debugging
                    Swal.fire('Error', 'An error occurred while processing your request.', 'error');
                },
                complete: function() {
                    mainLoader('hide'); // Always hide loader after AJAX completes
                }
            });
        }
    });
}

// ---------Gobalized crud coustum functions End-------
// ---------Datatable Checkbox Functions start-------
function toggleDeleteButton() {
    if ($('.checkboxid:checked').length > 0) {
        $('.btn-delete-multiple').removeClass('btn-secondary').addClass('btn-danger');
    } else {
        $('.btn-delete-multiple').addClass('btn-secondary').removeClass('btn-danger');
    }
}

function updateDtMasterCheckbox() {
    var totalCheckboxes = $('.checkboxid').length;
    var checkedCheckboxes = $('.checkboxid:checked').length;

    // If all checkboxes are checked, check the master checkbox
    $('#dtmastercheckbox').prop('checked', totalCheckboxes === checkedCheckboxes);
}
// ---------Datatable Checkbox Functions end-------


function loadsection(div,url)
{
	$.get(url).done(function(res){
	mainLoader("hide");
	$('#'+div).html(res);
		
	});
}