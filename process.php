<?php

// Only accept form submissions
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Invalid request method.");
}

// Retrieve employee details
$full_name = trim($_POST["full_name"] ?? "");
$employee_id = trim($_POST["employee_id"] ?? "");
$email = trim($_POST["email"] ?? "");
$department = trim($_POST["department"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$sport = trim($_POST["sport"] ?? "");

// Check for empty fields
if (
    $full_name === "" ||
    $employee_id === "" ||
    $email === "" ||
    $department === "" ||
    $phone === "" ||
    $sport === ""
) {
    exit("Please fill in all required fields.");
}

// Check email address
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Please enter a valid email address.");
}

// Validate length of submitted information
if (
    strlen($full_name) > 100 ||
    strlen($employee_id) > 50 ||
    strlen($email) > 150 ||
    strlen($department) > 100 ||
    strlen($phone) > 30
) {
    exit("One or more fields are too long.");
}

$allowed_sports = [
    "Football",
    "Volleyball",
    "Basketball",
    "Athletics",
    "Tug of War",
    "Badminton",
    "Table Tennis"
];

if (!in_array($sport, $allowed_sports, true)) {
    exit("Please select a valid sport.");
}

// Connect and store registration
try {

    require "config.php";

    $sql = "INSERT INTO registrations
            (full_name, employee_id, email,
             department, phone, sport)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssssss",
        $full_name,
        $employee_id,
        $email,
        $department,
        $phone,
        $sport
    );

    $stmt->execute();

    echo "<h1>Registration Successful!</h1>";
    echo "<p>Your Sports Day registration has been saved.</p>";
    echo '<a href="index.html">Back to Registration Form</a>';

    $stmt->close();
    $conn->close();

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo "Registration failed. Please try again.";
}

?>