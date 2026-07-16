<?php
$error = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Check whether a file is selected
    if (isset($_FILES['profile']) && $_FILES['profile']['error'] == 0) {

        // Maximum file size: 1 MB
        if ($_FILES['profile']['size'] <= 1048576) {

            // Allowed file types
            $types = ['image/png', 'image/jpeg', 'image/gif'];

            if (in_array($_FILES['profile']['type'], $types)) {

                // Create images folder if it doesn't exist
                if (!is_dir("images")) {
                    mkdir("images", 0777, true);
                }

                // Upload the file
                if (move_uploaded_file($_FILES['profile']['tmp_name'], "images/" . $_FILES['profile']['name'])) {

                    $success = "File uploaded successfully.";

                } else {
                    $error['profile'] = "File upload failed.";
                }

            } else {
                $error['profile'] = "Only PNG, JPEG, and GIF files are allowed.";
            }

        } else {
            $error['profile'] = "File size exceeds 1 MB.";
        }

    } else {
        $error['profile'] = "Please choose a file.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload Example</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background-color:#f2f2f2;
        }

        .container{
            width:400px;
            margin:80px auto;
            padding:20px;
            background:#fff;
            border-radius:8px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
        }

        h1{
            text-align:center;
        }

        input[type=file]{
            width:100%;
            margin:15px 0;
        }

        input[type=submit]{
            padding:10px 20px;
            background:#007BFF;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;
        }

        input[type=submit]:hover{
            background:#0056b3;
        }

        .success{
            color:green;
            margin-top:15px;
            font-weight:bold;
        }

        .error{
            color:red;
            margin-top:15px;
            font-weight:bold;
        }
    </style>

</head>
<body>

<div class="container">

    <h1>File Upload Example</h1>

    <form action="" method="post" enctype="multipart/form-data">

        <label><strong>Profile Image:</strong></label><br>

        <input type="file" name="profile">

        <input type="submit" value="Upload">

    </form>

    <?php
        if(!empty($success)){
            echo "<p class='success'>$success</p>";
        }

        if(isset($error['profile'])){
            echo "<p class='error'>{$error['profile']}</p>";
        }
    ?>

</div>

</body>
</html>