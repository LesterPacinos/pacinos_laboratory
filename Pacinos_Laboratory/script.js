$(document).ready(function (){
    $("#table-information").DataTable();
});

$(document).on('click', '#btnDelete', function(e){
    e.preventDefault();
    var data_id = $(this).val();

    if(confirm("Are you sure to delete this item?"))
    {
        $.ajax({
            type: "POST",
            url: "action.php",
            data: {
                'delete_data':true,
                'data_id':data_id
            },
            success:function (response){
                var res = JSON.parse(response);
                if(res.status == 500){
                    alert(res.message);
                } else {
                    $('#table-information').load(location.href + " #table-information");
                    Swal.fire({
                        title: "Deleted!",
                        text: res.message,
                        icon: "success"
                    });
                }
            }
        });
    }
});

$(document).on('submit', '#insert_data', function(e){
    e.preventDefault();
    var formData = new FormData(this);
    formData.append("save_data", true);

    $.ajax({
        type: "POST",
        url: "action.php",
        data: formData,
        processData:false,
        contentType:false,
        success: function(response){
            var res = JSON.parse(response);

            if(res.status == 500){
                alert(res.message);
            } else {
                $('#table-information').load(location.href + " #table-information");     
                $("#exampleModal").modal('hide');
                $("#insert_data")[0].reset();
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open');

                Swal.fire({
                    title: "Inserted!",
                    text: res.message,
                    icon: "success"
                });
            }
        }
    });
});

$(document).on('click', '.btnEdit', function(e){
    e.preventDefault();
    var userId = $(this).val();

    $.ajax({
        type: "POST",
        url: "action.php",
        data: { edit_id: userId },
        success: function(response){
            var res = JSON.parse(response);
            if(res.status == 404){
                alert(res.message);
            } else {
                $("#edit_id").val(res.data.id);
                $("#edit_name").val(res.data.name);
                $("#edit_email").val(res.data.email);
                $("#edit_phone").val(res.data.phone);
                $("#edit_address").val(res.data.address);

                if(res.data.image){
                    $("#current_image").attr("src", "uploads/" + res.data.image);
                } else {
                    $("#current_image").attr("src", "");
                }

                $("#editModal").modal("show");
            }
        }
    });
});

$(document).on('submit', '#update_data', function(e){
    e.preventDefault();
    var formData = new FormData(this);
    formData.append("update_data", true);

    $.ajax({
        type: "POST",
        url: "action.php",
        data: formData,
        processData:false,
        contentType:false,
        success: function(response){
            var res = JSON.parse(response);
            if(res.status == 500){
                alert(res.message);
            } else {
                $('#table-information').load(location.href + " #table-information");
                $('#editModal').modal('hide');
                $('#update_data')[0].reset();
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open');

                Swal.fire({
                    title: "Updated!",
                    text: res.message,
                    icon: "success"
                });
            }
        }
    });
});



