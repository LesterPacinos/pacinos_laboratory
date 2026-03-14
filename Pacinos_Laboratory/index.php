<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD PROJECT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.7/css/dataTables.bootstrap5.css">
</head>

<body>
    <?php
        include './insert-modal.php';
        include './edit-modal.php';
    ?>

    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#insertModal">
      Launch Insert Modal
    </button>

    <table id="table-information" class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $connection = mysqli_connect("localhost", "root", "","pacinos_laboratory");
            $query = "SELECT * FROM userinfo";
            $result = mysqli_query($connection,$query);
            if(mysqli_num_rows($result) > 0 )
            {
                foreach($result as $data)
                {
                    ?>
                    <tr>
                        <td><?php echo $data['id']?></td>
                        <td><?php echo $data['name']?></td>
                        <td><?php echo $data['email']?></td>
                        <td><?php echo $data['phone']?></td>
                        <td><?php echo $data['address']?></td>
                        <td>
                            <?php
                            if($data['image']){
                                echo '<img src="./uploads/'.$data['image'].'" alt="User Image" class="img-thumbnail" width="60" height="60">';
                            } else {
                                echo 'No Image';
                            }
                            ?>
                        </td>

                        <td>
                            <button id="btnDelete" class="btn btn-danger" value="<?php echo $data['id']?>">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                            <button class="btn btn-warning btnEdit" value="<?php echo $data['id']?>" 
                                    data-bs-toggle="modal" data-bs-target="#editModal">
                                <i class="fa-solid fa-edit"></i>
                            </button>
                        
                        </td>
                    </tr>
                    <?php
                }
            }
            ?>
        </tbody>
    </table>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/2.3.7/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.7/js/dataTables.bootstrap5.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
