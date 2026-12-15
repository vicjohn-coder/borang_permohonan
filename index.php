<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $_SESSION["dashboard_visits"] = ($_SESSION["dashboard_visits"] ?? 0) + 1;
}

include 'proses.php';

$latestRecord = null;
$databaseError = false;

try {
    $dashboardDb = new mysqli("localhost", "root", "", "db_borang");
    $result = $dashboardDb->query(
        "SELECT id, name, email, message FROM messages ORDER BY id DESC LIMIT 1"
    );
    $latestRecord = $result->fetch_assoc();
    $result->free();
    $dashboardDb->close();
} catch (mysqli_sql_exception $exception) {
    $databaseError = true;
}

$latestRecordJson = json_encode(
    $latestRecord,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE
);

require 'borang.view.php';