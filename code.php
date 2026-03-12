<?php
session_start();
include('components/pdo.php');


if(isset($_POST['update_player_btn'])){

    $player_id = $_POST['player_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $new_image = $_FILES['image']['name'];
    $old_image = $_POST['old_image'];

    if($new_image != ""){
        $update_filename = $new_image;

        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/". $new_image);

        if(file_exists("uploads/". $old_image) && $old_image != ""){
            unlink("uploads/" . $old_image);
        }
    }else{
        $update_filename = $old_image;
    }

    try{
        $query = "UPDATE players SET name=:name, email=:email, phone=:phone, address=:address, image=:image WHERE id=:id  LIMIT 1";
        $stmt = $sql->prepare($query);

        $data = [
            ':name' => $name,
            ':email' => $email,
            ':phone' => $phone,
            ':address' => $address,
            ':image' => $update_filename,
            ':id' => $player_id
        ];
        $query_execute = $stmt->execute($data);

        if($query_execute){
            $_SESSION['message'] = "Updated Successfully!";
            header('Location: index.php');
            exit();
        }else{
            $_SESSION['message'] = "Not Updated";
            header('Location: index.php');
            exit();
        }

    }catch (PDOException $e){
        echo $e->getMessage();
    }
}


if(isset($_POST['create_player_btn'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    $folder = "uploads/" . $image;

    move_uploaded_file($tmp, $folder);

    $query = "INSERT INTO players (name, email, phone, address, image) 
                        VALUES (:name, :email, :phone, :address, :image)";
    $stmt = $sql->prepare($query);

    $data = [
        ':name' => $name,
        ':email' => $email,
        ':phone' => $phone,
        ':address' => $address,
        ':image' => $image
    ];

    $query_execute = $stmt->execute($data);
    if($query_execute){
        $_SESSION['message'] = "Inserted Successfully!";
        header('Location: index.php');
        exit();
    }
    else{
        $_SESSION['message'] = "Not Inserted!";
        header('Location: index.php');
        exit();
    }
}

?>