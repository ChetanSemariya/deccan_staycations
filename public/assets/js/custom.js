$(document).ready(function(){
    // Check admin password is correct or not
    $("#current_pwd").keyup(function(){
        var current_pwd = $("#current_pwd").val();
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type:'post',
            url:BaseadminUrl + '/' +'check_current_password',
            data:{current_pwd:current_pwd},
            success:function(resp){
                if(resp == "false"){
                    $("#vefiryCurrentPwd").html("Old Password is Incorrect !");
                }else if(resp == "true"){
                    $("#vefiryCurrentPwd").html("Old Password is correct !");
                }
            },error:function(){
                alert('Error');
            }
        })
    });
});

// update watchmen status
$(document).on('click', '.updateWatchmenStatus', function(){
    var status = $(this).children('i').attr('status');
    var watchmen_id = $(this).attr('watchmen_id');
    
    $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type : 'POST',
        url : 'update-watchmen-status',
        data : {status:status,watchmen_id:watchmen_id},
        success:function(resp){
            if(resp['status'] == 0){
                $("#watchmen-"+watchmen_id).html("<i class='fas fa-toggle-off' style='color:grey' status='Inactive'></i>");
            }else if(resp['status'] ==1){
                $("#watchmen-"+watchmen_id).html("<i class='fas fa-toggle-on' style='color:#3f6ed3' status='Active'></i>");
            }

            toastr.success(resp.message);
        },error:function(){
            toastr.error('Something went wrong!');
        }
    });
});

// update recipe of the week status
$(document).on('click', '.updateRecipeOftheWeekStatus', function(){
    var status = $(this).children('i').attr('status');
    var recipe_id = $(this).attr('recipe_id');
    
    const confirmationMessage = status == 'Inactive'
        ? "Are you sure you want to make this recipe of the week?"
        : "Are you sure you want to remove this recipe from recipe of the week?";
    
    if(confirm(confirmationMessage)) {
        $.ajax({
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type : 'post',
            url : 'update-recipeoftheweek-status',
            data : {status:status,recipe_id:recipe_id},
            success:function(resp){
                if(resp['status'] == 0){
                    $("#recipe-"+recipe_id).html("<i class='fas fa-toggle-off' style='color:grey' status='Inactive'></i>");
                }else if(resp['status'] ==1){
                    $("#recipe-"+recipe_id).html("<i class='fas fa-toggle-on' style='color:#3f6ed3' status='Active'></i>");
                }
            },error:function(){
                alert('Error');
            }
        });
    }    
});

// update doctor status
$(document).on('click', '.updateProfessionalStatus', function(){
    var status = $(this).children('i').attr('status');
    var doctor_id = $(this).attr('doctor_id');
    
    $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: 'update-doctor-status',
        type : 'post',
        data : {status:status,doctor_id:doctor_id},
        success:function(resp){
            if(resp['status'] == 0){
                $("#doctor-"+doctor_id).html("<i class='fas fa-toggle-off' style='color:grey' status='Inactive'></i>");
            }else if(resp['status'] ==1){
                $("#doctor-"+doctor_id).html("<i class='fas fa-toggle-on' style='color:#3f6ed3' status='Active'></i>");
            }
        },error:function(){
            alert('Error');
        }
    });
    
});

// popular recipe status
function handleStatusChange(selector, url, messages) {
    let previousValue;

    $(document).on('focus', selector, function () {
        // Store the current value before the change
        previousValue = $(this).val();
    });
    
    $(document).on('change', selector, function () {
        const selectElement = $(this);
        const status = selectElement.val();
        const id = selectElement.data('id');

        const confirmationMessage = status == "1" 
            ? messages.confirmActivate 
            : messages.confirmDeactivate;

        if (confirm(confirmationMessage)) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: url,
                method: 'POST',
                data: {
                    id: id,
                    status: status,
                },
                success: function (response) {
                    if (response.success) {
                        toastr.success(response.message);
                    } else {
                        toastr.error(response.message || 'Failed to update status.');
                    }
                },
                error: function (xhr) {
                    toastr.error('An error occurred while updating status.');
                }
            });
        } else {
            // Revert the dropdown to its previous value if canceled
            selectElement.val(previousValue);
        }
    });
}

// Usage for recipes
handleStatusChange('.statusChange', 'update-status', {
    confirmActivate: "Are you sure you want to make this recipe popular?",
    confirmDeactivate: "Are you sure you want to remove this recipe from popular?"
});

// Usage for stories
handleStatusChange('.storystatusChange', 'update-best-from-the-champs-status', {
    confirmActivate: "Are you sure you want to make this story best of the champs?",
    confirmDeactivate: "Are you sure you want to remove this story from best of the champs?"
});

// update SubCategory status
$(document).on('click', '.updateSubCategoryStatus', function(){
    var status = $(this).children('i').attr('status');
    var subcategory_id = $(this).attr('subcategory_id');
    // alert(subcategory_id);
    $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type : 'post',
        url : 'update-subcategory-status',
        data : {status:status,subcategory_id:subcategory_id},
        success:function(resp){
            if(resp['status'] == 0){
                $("#subcategory-"+subcategory_id).html("<i class='fas fa-toggle-off' style='color:grey' status='Inactive'></i>");
            }else if(resp['status'] ==1){
                $("#subcategory-"+subcategory_id).html("<i class='fas fa-toggle-on' style='color:#3f6ed3' status='Active'></i>");
            }
        },error:function(){
            alert('Error');
        }
    });
});

// alert fade-out
$('#validation-alert').fadeOut(4000);


/* --- Common Delete Function for all the modules */
$(document).on('click', ".confirmDelete", function(){
   var record = $(this).attr('record');
   var record_id = $(this).attr('record_id');
   Swal.fire({
    title: 'Are you sure?',
    text: "You won't be able to revert this!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
    if (result.isConfirmed) {
        Swal.fire(
        'Deleted!',
        'Your file has been deleted.',
        'success'
        )
        
        var root = $('#rootUrl').val();
        window.location.href = root + "/admin/"+record+"/"+record_id;
    }
    });
});
