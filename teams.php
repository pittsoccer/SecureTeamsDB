
<?php
session_start();

if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
} else {
    header("location: index.php");
    exit();
}
?>

<!DOCTYPE html>

<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
    </head>
    <body>
        <h2>Term Project Teams</h2>
        <?php
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "termproj";

        // Create connection
        $conn = new mysqli($servername, $username, $password, $dbname);
        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $sql = "SELECT * FROM assignments";
        // Execute the SQL query
        $result = $conn->query($sql);

        // Process the result set
        if ($result->num_rows > 0) {
            // Output data of each row
            while ($row = $result->fetch_assoc()) {
                echo "id: " . $row["id"] . " - Name: " . $row["student"] . " " . $row["topic"] . "<br>";
            }
        } else {
            echo "0 results";
        }

        $conn->close();
        ?>

    </body>
</html>
