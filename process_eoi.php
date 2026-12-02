<?php
/*
  File:        process_eoi.php
  Project:     COS10026 Assessment – Applied Web Project Part 2
  Company:     LearnLoop (G04 – Educational Technology)
  Author:      Vo Nguyen Trung Nhan (106681032)
  Description: Validates EOI form submissions and inserts records into the eoi table.
*/

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: apply.php");
    exit;
}

require_once "db_connect.inc";

$conn = db_connect();
if (!$conn) {
    exit("Database connection failed.");
}

$create_table_sql = "CREATE TABLE IF NOT EXISTS eoi (
  EOInumber INT NOT NULL AUTO_INCREMENT,
  jobref VARCHAR(10) NOT NULL,
  firstname VARCHAR(20) NOT NULL,
  lastname VARCHAR(20) NOT NULL,
  dayofbirth DATE NOT NULL,
  gender VARCHAR(10) NOT NULL,
  streetaddress VARCHAR(40) NOT NULL,
  suburb VARCHAR(40) NOT NULL,
  state VARCHAR(10) NOT NULL,
  postcode VARCHAR(10) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phonenumber VARCHAR(20) NOT NULL,
  skills VARCHAR(255) DEFAULT '',
  otherinfo TEXT,
  status ENUM('New', 'Current', 'Final') NOT NULL DEFAULT 'New',
  PRIMARY KEY (EOInumber)
)";

$conn->query($create_table_sql);
function clean_str(string $val): string {
    return stripslashes(trim($val));
}

$data = [
    "jobref"        => clean_str($_POST["jobref"] ?? ""),
    "firstname"     => clean_str($_POST["firstname"] ?? ""),
    "lastname"      => clean_str($_POST["lastname"] ?? ""),
    "dayofbirth"    => clean_str($_POST["dayofbirth"] ?? ""),
    "gender"        => clean_str($_POST["gender"] ?? ""),
    "streetaddress" => clean_str($_POST["streetaddress"] ?? ""),
    "suburb"        => clean_str($_POST["suburb"] ?? ""),
    "state"         => clean_str($_POST["state"] ?? ""),
    "postcode"      => clean_str($_POST["postcode"] ?? ""),
    "email"         => clean_str($_POST["email"] ?? ""),
    "phonenumber"   => clean_str($_POST["phonenumber"] ?? ""),
    "otherinfo"     => clean_str($_POST["otherinfo"] ?? ""),
];

$skills_list = is_array($_POST["skills"] ?? null)
    ? array_filter(array_map("clean_str", $_POST["skills"]))
    : [];
$skills = implode(", ", $skills_list);

$errors = [];

if (!preg_match('/^[A-Za-z0-9]{5}$/', $data["jobref"])) {
    $errors[] = "Job reference must be 5 letters or numbers.";
}
if ($data["firstname"] === "" || strlen($data["firstname"]) > 20) {
    $errors[] = "First name is required (max 20 characters).";
}
if ($data["lastname"] === "" || strlen($data["lastname"]) > 20) {
    $errors[] = "Last name is required (max 20 characters).";
}
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data["dayofbirth"])) {
    $errors[] = "Date of birth must be YYYY-MM-DD.";
}
if ($data["gender"] === "") {
    $errors[] = "Gender is required.";
}
if ($data["streetaddress"] === "" || strlen($data["streetaddress"]) > 40) {
    $errors[] = "Street address is required (max 40 characters).";
}
if ($data["suburb"] === "" || strlen($data["suburb"]) > 40) {
    $errors[] = "Suburb/Town is required (max 40 characters).";
}
if ($data["state"] === "") {
    $errors[] = "State is required.";
}
if (!preg_match('/^\d{4}$/', $data["postcode"])) {
    $errors[] = "Postcode must be 4 digits.";
}
if ($data["email"] === "" || strlen($data["email"]) > 40 || !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Valid email is required (max 40 characters).";
}
if (!preg_match('/^[\d\s]{8,12}$/', $data["phonenumber"])) {
    $errors[] = "Phone number must be 8 to 12 digits/spaces.";
}

function e(string $val): string {
    return htmlspecialchars($val, ENT_QUOTES, "UTF-8");
}

function render_page(string $title, string $heading, string $body_html): void {
    echo "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><title>" . e($title) . "</title>";
    echo "<style>
      body { font-family: Arial, sans-serif; background: #f4f6f8; margin: 0; padding: 40px 16px; color: #1f2937; }
      .box { max-width: 640px; margin: 0 auto; background: #fff; border: 1px solid #d1d5db; border-radius: 8px; padding: 24px 28px; }
      h2 { margin-top: 0; font-size: 20px; }
      ul { padding-left: 20px; line-height: 1.6; }
      .badge { display: inline-block; background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 6px 12px; border-radius: 6px; font-weight: bold; }
      .btn { display: inline-block; margin-top: 16px; padding: 8px 14px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 6px; font-size: 14px; }
    </style></head><body><div class='box'><h2>" . e($heading) . "</h2>{$body_html}</div></body></html>";
}

if (!empty($errors)) {
    $items = "";
    foreach ($errors as $err) {
        $items .= "<li>" . e($err) . "</li>";
    }
    $html = "<ul>{$items}</ul><a class='btn' href='apply.php'>Back to Application Form</a>";
    render_page("Application Error", "Please fix the following errors:", $html);
    $conn->close();
    exit;
}

$sql = "INSERT INTO eoi (
    jobref, firstname, lastname, dayofbirth, gender,
    streetaddress, suburb, state, postcode, email,
    phonenumber, skills, otherinfo, status
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'New')";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    $conn->close();
    exit("Failed to prepare statement.");
}

$status_default = "New";
$stmt->bind_param(
    "sssssssssssss",
    $data["jobref"],
    $data["firstname"],
    $data["lastname"],
    $data["dayofbirth"],
    $data["gender"],
    $data["streetaddress"],
    $data["suburb"],
    $data["state"],
    $data["postcode"],
    $data["email"],
    $data["phonenumber"],
    $skills,
    $data["otherinfo"]
);

if ($stmt->execute()) {
    $eoi_number = (string)$stmt->insert_id;
    $html = "<p class='badge'>Your EOI reference number: #" . e($eoi_number) . "</p><br>"
          . "<a class='btn' href='apply.php'>Submit another application</a>";
    render_page("Application Submitted", "Expression of Interest Submitted!", $html);
} else {
    $html = "<p>Error saving application: " . e($stmt->error) . "</p>"
          . "<a class='btn' href='apply.php'>Back to Application Form</a>";
    render_page("Database Error", "Could not save application", $html);
}

$stmt->close();
$conn->close();