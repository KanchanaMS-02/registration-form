<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars(trim($_POST["fullname"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $phone = htmlspecialchars(trim($_POST["phone"]));
    $dob = htmlspecialchars(trim($_POST["dob"]));
    $gender = htmlspecialchars(trim($_POST["gender"]));
    $course = htmlspecialchars(trim($_POST["course"]));
    $address = htmlspecialchars(trim($_POST["address"]));

} else {
    header("Location: index.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
    <h1>Registration Successful!</h1>
    <p>Your submitted details are shown below.</p>

    <p><b>Full Name:</b> <?php echo $name; ?></p>
    <p><b>Email:</b> <?php echo $email; ?></p>
    <p><b>Phone:</b> <?php echo $phone; ?></p>
    <p><b>Date of Birth:</b> <?php echo $dob; ?></p>
    <p><b>Gender:</b> <?php echo $gender; ?></p>
    <p><b>Course:</b> <?php echo $course; ?></p>
    <p><b>Address:</b> <?php echo $address; ?></p>

    <button onclick="window.location.href='index.html'">
        Back to Form
    </button>
</div>

</body>
</html>