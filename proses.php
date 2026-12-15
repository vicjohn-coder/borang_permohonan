<?php
$submitted = $_SESSION["flash_success"] ?? "";
$error = $_SESSION["flash_error"] ?? "";
unset($_SESSION["flash_success"], $_SESSION["flash_error"]);

$record_id = "";
$name = "";
$email = "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $raw_id      = trim($_POST["record_id"] ?? "");
    $raw_name    = trim($_POST["name"] ?? "");
    $raw_email   = trim($_POST["email"] ?? "");
    $raw_message = trim($_POST["message"] ?? "");

    $record_id = $raw_id;
    $name = $raw_name;
    $email = $raw_email;
    $message = $raw_message;

    if ($raw_name === "" || $raw_email === "" || $raw_message === "") {
        $error = "Sila lengkapkan semua ruangan.";
    } elseif (!filter_var($raw_email, FILTER_VALIDATE_EMAIL)) {
        $error = "Sila masukkan alamat emel yang sah.";
    } else {
        $conn = new mysqli("localhost", "root", "", "db_borang");
        if ($conn->connect_error) {
            $error = "Pangkalan data tidak dapat disambungkan.";
        } else {
            $isUpdate = ctype_digit($raw_id) && (int) $raw_id > 0;

            if ($isUpdate) {
                $id = (int) $raw_id;
                $stmt = $conn->prepare(
                    "UPDATE messages SET name = ?, email = ?, message = ? WHERE id = ?"
                );
                if ($stmt) {
                    $stmt->bind_param("sssi", $raw_name, $raw_email, $raw_message, $id);
                }
            } else {
                $stmt = $conn->prepare(
                    "INSERT INTO messages (name, email, message) VALUES (?, ?, ?)"
                );
                if ($stmt) {
                    $stmt->bind_param("sss", $raw_name, $raw_email, $raw_message);
                }
            }

            if (!$stmt) {
                $error = "Permohonan tidak dapat disimpan.";
            } elseif (!$stmt->execute()) {
                $error = "Permohonan tidak dapat disimpan.";
                $stmt->close();
            } else {
                $stmt->close();
                $conn->close();

                $_SESSION["flash_success"] = $isUpdate
                    ? "Rekod berjaya dikemas kini!"
                    : "Terima kasih, permohonan anda telah dihantar!";

                header("Location: " . $_SERVER["PHP_SELF"]);
                exit;
            }

            $conn->close();
        }
    }
}