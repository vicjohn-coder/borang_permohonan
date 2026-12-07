<?php
$submitted = false;
$error = "";
$name = "";
$email = "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $raw_name    = trim($_POST["name"] ?? "");
    $raw_email   = trim($_POST["email"] ?? "");
    $raw_message = trim($_POST["message"] ?? "");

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
            $stmt = $conn->prepare(
                "INSERT INTO messages (name, email, message) VALUES (?, ?, ?)"
            );

            if (!$stmt) {
                $error = "Permohonan tidak dapat disimpan.";
            } else {
                $stmt->bind_param("sss", $raw_name, $raw_email, $raw_message);

                if (!$stmt->execute()) {
                    $error = "Permohonan tidak dapat disimpan.";
                } else {
                    $submitted = true;
                    $name = "";
                    $email = "";
                    $message = "";
                }

                $stmt->close();
            }

            $conn->close();
        }
    }
}
?>