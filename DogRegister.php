<?php

$conn = new mysqli("localhost", "root", "", "dog");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

if(isset($_POST['save'])){

    $name = $_POST['name'];
    $breed = $_POST['breed'];
    $age = $_POST['age'];
    $address = $_POST['address'];
    $color = $_POST['color'];
    $height = $_POST['height'];
    $weight = $_POST['weight'];

    $sql = "INSERT INTO dogs
            (name, breed, age, address, color, height, weight)
            VALUES
            ('$name','$breed','$age','$address','$color','$height','$weight')";

    if($conn->query($sql) === TRUE){
        echo "<script>alert('Dog Information Saved Successfully!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dog Registration System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Dog Registration Form</h2>

    <form method="POST">

        <label>Name</label>
        <input type="text" name="name" required>

        <label>Breed</label>
        <input type="text" name="breed" required>

        <label>Age</label>
        <input type="text" name="age" required>

        <label>Address</label>
        <input type="text" name="address" required>

        <label>Color</label>
        <input type="text" name="color" required>

        <label>Height(cm)</label>
        <input type="text" name="height" required>

        <label>Weight(kg)</label>
        <input type="text" name="weight" required>

        <button type="submit" name="save">Save Dog</button>

    </form>

    <br>

    <a href="DogView.php" class="view-btn">
        View Dog Records
    </a>

</div>

</body>
</html>