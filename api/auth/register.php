<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../config.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->username) && !empty($data->email) && !empty($data->password)) {
    // Check if username already exists
    $check_query = "SELECT user_id FROM users WHERE username = :username";
    $check_stmt = $db->prepare($check_query);
    $check_stmt->bindParam(":username", $data->username);
    $check_stmt->execute();

    if($check_stmt->rowCount() > 0) {
        http_response_code(400);
        echo json_encode(array("message" => "Username already exists"));
        exit();
    }

    // Check if email already exists
    $check_email_query = "SELECT user_id FROM users WHERE email = :email";
    $check_email_stmt = $db->prepare($check_email_query);
    $check_email_stmt->bindParam(":email", $data->email);
    $check_email_stmt->execute();

    if($check_email_stmt->rowCount() > 0) {
        http_response_code(400);
        echo json_encode(array("message" => "Email already exists"));
        exit();
    }

    // Hash password
    $password_hash = password_hash($data->password, PASSWORD_DEFAULT);

    // Insert user
    $query = "INSERT INTO users (username, password_hash, role, email) VALUES (:username, :password_hash, :role, :email)";

    $stmt = $db->prepare($query);

    $stmt->bindParam(":username", $data->username);
    $stmt->bindParam(":password_hash", $password_hash);
    $stmt->bindParam(":role", $data->role);
    $stmt->bindParam(":email", $data->email);

    if($stmt->execute()) {
        $user_id = $db->lastInsertId();
        http_response_code(201);
        echo json_encode(array(
            "message" => "User created successfully",
            "user_id" => $user_id
        ));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to create user"));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Incomplete data"));
}
?>
