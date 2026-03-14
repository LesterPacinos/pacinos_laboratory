<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);

$con = mysqli_connect("localhost", "root", "", "pacinos_laboratory");
if(!$con){
    die('Connection Failed: ' . mysqli_connect_error());
}

if(isset($_POST['delete_data'])){
    $data_id = mysqli_real_escape_string($con, $_POST['data_id']);
    $query = "DELETE FROM userinfo WHERE id='$data_id'";
    $query_run = mysqli_query($con, $query);

    echo json_encode($query_run
        ? ['status'=>200,'message'=>'Deleted Successfully']
        : ['status'=>500,'message'=>'Not Deleted']);
    return;
}

if(isset($_POST['save_data'])){
    $email   = mysqli_real_escape_string($con,$_POST['email']);
    $name    = mysqli_real_escape_string($con,$_POST['name']);
    $phone   = mysqli_real_escape_string($con,$_POST['phone']);
    $address = mysqli_real_escape_string($con,$_POST['address']);

    $image = null;
    if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK){
        $image = time().'_'.basename($_FILES['image']['name']);
        $target = __DIR__."//uploads/".$image; 
        if(!move_uploaded_file($_FILES['image']['tmp_name'], $target)){
            echo json_encode(['status'=>500,'message'=>'Image upload failed']);
            return;
        }
    }

    $query = "INSERT INTO userinfo (email, name, phone, address, image) 
              VALUES ('$email', '$name', '$phone', '$address', '$image')";
    $result = mysqli_query($con, $query);

    echo json_encode($result
        ? ['status'=>200,'message'=>'Your data has been recorded.']
        : ['status'=>500,'message'=>'Error inserting data']);
    return;
}

if(isset($_POST['edit_id'])){
    $edit_id = mysqli_real_escape_string($con, $_POST['edit_id']);
    $query = "SELECT * FROM userinfo WHERE id='$edit_id' LIMIT 1";
    $query_run = mysqli_query($con, $query);

    if(mysqli_num_rows($query_run) > 0){
        $row = mysqli_fetch_assoc($query_run);
        echo json_encode(['status'=>200,'data'=>$row]);
    } else {
        echo json_encode(['status'=>404,'message'=>'Data not found']);
    }
    return;
}

if(isset($_POST['view_id'])){
    $view_id = mysqli_real_escape_string($con, $_POST['view_id']);
    $query = "SELECT image FROM userinfo WHERE id='$view_id' LIMIT 1";
    $query_run = mysqli_query($con, $query);

    if(mysqli_num_rows($query_run) > 0){
        $row = mysqli_fetch_assoc($query_run);
        echo json_encode(['status'=>200,'image'=>"uploads/".$row['image']]);
    } else {
        echo json_encode(['status'=>404,'message'=>'Image not found']);
    }
    return;
}

if(isset($_POST['update_data'])){
    $id      = mysqli_real_escape_string($con,$_POST['id']);
    $email   = mysqli_real_escape_string($con,$_POST['email']);
    $name    = mysqli_real_escape_string($con,$_POST['name']);
    $phone   = mysqli_real_escape_string($con,$_POST['phone']);
    $address = mysqli_real_escape_string($con,$_POST['address']);

    $query = "UPDATE userinfo SET email='$email', name='$name', phone='$phone', address='$address'";

    if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK){
        $image = time().'_'.basename($_FILES['image']['name']);
        $target = __DIR__."//uploads/".$image;
        if(move_uploaded_file($_FILES['image']['tmp_name'], $target)){
            $query .= ", image='$image'";
        }
    }

    $query .= " WHERE id='$id'";
    $query_run = mysqli_query($con, $query);

    echo json_encode($query_run
        ? ['status'=>200,'message'=>'Updated Successfully']
        : ['status'=>500,'message'=>'Update Failed']);
    return;
}
?>
