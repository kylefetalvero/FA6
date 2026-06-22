<?php

$conn = new mysqli("localhost", "root", "", "dog");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM dogs";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dog Information Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="table-container">

    <h2>Dog Information Records</h2>

    <table>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Breed</th>
            <th>Age</th>
            <th>Address</th>
            <th>Color</th>
            <th>Height</th>
            <th>Weight</th>
        </tr>

        <?php

        if($result->num_rows > 0){

            while($row = $result->fetch_assoc()){

                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['name']."</td>";
                echo "<td>".$row['breed']."</td>";
                echo "<td>".$row['age']."</td>";
                echo "<td>".$row['address']."</td>";
                echo "<td>".$row['color']."</td>";
                echo "<td>".$row['height']."</td>";
                echo "<td>".$row['weight']."</td>";
                echo "</tr>";
            }
        }

        ?>

    </table>

    <br>

    <a href="DogRegister.php" class="view-btn">
        Add New Dog
    </a>

</div>

</body>
</html>