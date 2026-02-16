
<?php

session_start();

if ($_POST['pass'] == 'bar') {
    $_SESSION['username'] = "foo";
    header("location: teams.php");
} else {
    header("location: index.php");
}
