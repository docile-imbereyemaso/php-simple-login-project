<?php 

include("./process/process.php");
mysqli_close($conn);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Simple student management system</h1> 
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" enctype="multipart/form-data">
        <div>
            <label for="firstName">First name:</label>
            <input type="text" name="firstName" id="firstName" placeholder="Enter your first name..." name="firstName" required>
        </div>
        <div>
            <label for="secondName">Second name:</label>
            <input type="text" name="secondName" id="secondName" placeholder="Enter your second name..." name="secondName" required>
        </div>
        <div>
            <label for="email">Email: </label>
            <input type="text" name="email" id="email" placeholder="Enter your email..." name="email" required>
        </div>
        <div>
            <label for="profilePicture">Profile picture:</label>
            <input type="file" name="photo" id="profilePicture" accept="image/*" required>
        </div>

        <div>
            <label for="password">
                password:
            </label>
            <input type="password" name="password" id="password" placeholder="Enter your password..." name="password" required>
        </div>

        <button type="submit" name="save_user">Submit</button>
    </form>
</body>
</html>