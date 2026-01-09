<?php
include("config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $json_data = file_get_contents("php://input");
    $dataObject = json_decode($json_data, true);

    // Generate unique teacher ID
    $uniqueId = "T" . time();

    // Teacher personal details
    $fname = $dataObject["fname"];
    $lname = $dataObject["lname"];
    $father = isset($dataObject["father"]) ? $dataObject["father"] : ""; // ✅ handle missing field safely
    $_class = $dataObject["class"];
    $_section = $dataObject["section"];
    $subject = $dataObject["subject"];
    $gender = $dataObject["gender"];

    // Date of birth
    $dobString = $dataObject["dob"];
    $timestamp = strtotime($dobString);
    $dob = date('d-m-Y', $timestamp);

    // Contact info
    $phone = $dataObject["phone"];
    $email = $dataObject["email"];
    $address = $dataObject["address"];
    $city = $dataObject["city"];
    $zip = $dataObject["zip"];
    $state = $dataObject["state"];

    // Guardian details
    $guardian = $dataObject["guardian"];
    $gphone = $dataObject["gphone"];
    $gaddress = $dataObject["gaddress"];
    $gcity = $dataObject["gcity"];
    $gzip = $dataObject["gzip"];
    $relation = $dataObject["relation"];

    // Check if email already exists in users table
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        echo 'Email already exists!';
        exit;
    }

    // Insert teacher details
    $addTeacherDetailQuery = "INSERT INTO `teachers`
    (`s_no`, `id`, `fname`, `lname`, `father`, `class`, `section`, `subject`, `gender`, `dob`, `phone`, `email`, `address`, `city`, `zip`, `state`)
    VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $addTeacherDetailQuery);
    mysqli_stmt_bind_param($stmt, "sssssssssssssss", $uniqueId, $fname, $lname, $father, $_class, $_section, $subject, $gender, $dob, $phone, $email, $address, $city, $zip, $state);
    
    if (!mysqli_stmt_execute($stmt)) {
        echo "Error inserting teacher details: " . mysqli_error($conn);
        exit;
    }

    // Insert guardian details
    $addGuardianDetailQuery = "INSERT INTO `teacher_guardian`
    (`s_no`, `id`, `gname`, `gphone`, `gaddress`, `gcity`, `gzip`, `relation`)
    VALUES (NULL, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $addGuardianDetailQuery);
    mysqli_stmt_bind_param($stmt, "sssssss", $uniqueId, $guardian, $gphone, $gaddress, $gcity, $gzip, $relation);
    mysqli_stmt_execute($stmt);

    // Create user login entry
    $password = str_replace("-", "", $dob); 
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $addUserDetailQuery = "INSERT INTO `users`
    (`s_no`, `id`, `email`, `password_hash`, `role`, `theme`)
    VALUES (NULL, ?, ?, ?, 'teacher', 'light')";

    $stmt = mysqli_prepare($conn, $addUserDetailQuery);
    mysqli_stmt_bind_param($stmt, "sss", $uniqueId, $email, $passwordHash);
    mysqli_stmt_execute($stmt);

    echo 'success';
    
} else {
    echo "Invalid request!";
}
?>
