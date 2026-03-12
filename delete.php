<?php
session_start();
include('components/pdo.php');

if(isset($_POST['delete_player'])){

    $player_id = $_POST['delete_player'];

    try{
        $query = "DELETE FROM players WHERE id=?";
        $stmt = $sql->prepare($query);
        $stmt->execute([$player_id]);

        if($stmt){
            $_SESSION['message'] = "Deleted Successfully!";
            header('Location: index.php');
            exit();
        }else{
            $_SESSION['message'] = "Not Deleted";
            header('Location: index.php');
            exit();
        }

    }catch (PDOException $e){
        echo $e->getMessage();
    }
}


?>