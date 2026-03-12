<?php
session_start();
include('components/pdo.php');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Player</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

</head>
<body>
    <div class="container my-5">
        <div class="row">
            <div class="col-md-12 mt-4">

                <div class="card">
                    <div class="card-header">
                        <h1>Edit Player
                            <a class="btn btn-danger btn-lg float-end"href="index.php">Back</a>
                        </h1>
                            <hr>

                            <?php
                                if(isset($_GET['id'])){
                                    $player_id = $_GET['id'];

                                    $query = "SELECT * FROM players WHERE id=:id LIMIT 1";
                                    $stmt = $sql->prepare($query);
                                    $data = [':id' => $player_id];
                                    $stmt->execute($data);

                                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                                }
                            ?>

                            <form action="code.php" method="POST" enctype="multipart/form-data">

                                <input type="hidden" name="player_id" value="<?=$result['id']?>">
                                <input type="hidden" name="old_image" value="<?=$result['image']?>">

                                <div class="mb-3">
                                    <label>Name</label>
                                    <input type="text" name="name" value="<?= $result['name'] ?>"class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label>Email</label>
                                    <input type="text" name="email" value="<?= $result['email'] ?>"class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label>Phone</label>
                                    <input type="text" name="phone" value="<?= $result['phone'] ?>"class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label>Address</label>
                                    <input type="text" name="address" value="<?= $result['address'] ?>" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label>Image</label>
                                    <input type="file" name="image" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <button type="submit" name="update_player_btn" class="btn btn-primary btn-lg">Update Player</button>
                                </div>
                            </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>