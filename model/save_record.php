<?php
    include'../server/server.php';

    if (!isset($_SESSION['username'])) {
        if (isset($_SERVER["HTTP_REFERER"])) {
            header("Location: " . $_SERVER["HTTP_REFERER"]);
        }
    }

    $name     = $conn->real_escape_string($_POST['name']);
    $age      = $conn->real_escape_string($_POST['age']);
    $address  = $conn->real_escape_string($_POST['address']);
    $height  = $conn->real_escape_string($_POST['height']);
    $weight  = $conn->real_escape_string($_POST['weight']);
    $status   = $conn->real_escape_string($_POST['status']);
    $details  = $conn->real_escape_string($_POST['details']);

    if (!empty($name) && !empty($age) && !empty($address) && !empty($status) && !empty($details)) {
        $insert = "INSERT INTO tblrecords1 (`name`, `age`, `address`, `height`, `weight`, `status`, `details`) 
           VALUES ('$name', '$age', '$address', '$height', '$weight', '$status', '$details')";

        $result = $conn->query($insert);

        if ($result === true) {
            $_SESSION['message'] = 'Record added!';
            $_SESSION['success'] = 'success';
        } else {
            $_SESSION['message'] = 'Something went wrong!';
            $_SESSION['success'] = 'danger';
        }

    } else {
        $_SESSION['message'] = 'Please fill up the form completely!';
        $_SESSION['success'] = 'danger';
    }

    header("Location: ../records.php");
    $conn->close();

