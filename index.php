<?php
session_start();
include('components/pdo.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Players</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="container my-5">
        <h1>List of Players
            <a class="btn btn-primary btn-lg float-end" href="createplayer.php">Add Player</a>
        </h1>
            <hr>
            
                <?php if(isset($_SESSION['message'])) : ?>
                    <h4 class="alert alert-success"><?= $_SESSION['message']?></h4>
                <?php unset($_SESSION['message']);
                    endif; ?>

    </div>
        <div class="playertable container table-responsive my-5">
            <table class="table table-bordered table-striped table-hover align-middle mb-0">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Image</th>
                        <th>Created</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $query = "SELECT * FROM players ORDER BY id ASC";
                        $stmt = $sql->prepare($query);
                        $stmt->execute();

                        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        if($result){
                            $i = 1;
                            foreach($result as $row){
                            ?>
                                <tr>
                                    <td><?=$i++; ?></td>
                                    <td><?= $row['name'] ?></td>
                                    <td><?= $row['email'] ?></td>
                                    <td><?= $row['phone'] ?></td>
                                    <td><?= $row['address'] ?></td>
                                    <td>
                                    <img src="uploads/<?php echo $row['image']; ?>" alt="image" style="width: 50px; height: 50px; object-fit: cover;">
                                    </td>
                                    <td><?= $row['created_at'] ?></td>
                                    <td class="text-center">
                                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-primary">Edit</a>
                                    </td>
                                    <td>
                                        <form action="delete.php" method="POST">
                                            <button type="submit" name="delete_player" value="<?= $row['id'] ?>"class="btn btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php
                            }
                        }else{
                            ?>
                            <tr>
                                <td colspan="6">No Record Found</td>
                            </tr>
                            <?php
                        }
                    ?>
                    
                </tbody>
            </table>
        </div>
</body>
</html>