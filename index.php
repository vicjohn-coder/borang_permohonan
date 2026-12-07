<?php
session_start();
$_SESSION["dashboard_visits"] = ($_SESSION["dashboard_visits"] ?? 0) + 1;

include 'proses.php';

$latestRecord = null;
$databaseError = false;

try {
    $dashboardDb = new mysqli("localhost", "root", "", "db_borang");
    $result = $dashboardDb->query(
        "SELECT name, email, message FROM messages ORDER BY id DESC LIMIT 1"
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
</head>
<body class="container mt-5" style="max-width: 700px;">

    <header class="mb-4">
        <h1 class="h2">Dashboard</h1>
        <p class="text-muted">Pilih satu butang untuk melihat maklumat.</p>
        <div class="d-flex flex-wrap gap-2" role="group" aria-label="Dashboard sections">
            <button type="button" class="btn btn-outline-primary" data-panel="session-panel"
                    aria-controls="session-panel" aria-expanded="false">Session</button>
            <button type="button" class="btn btn-outline-primary" data-panel="cookies-panel"
                    aria-controls="cookies-panel" aria-expanded="false">Cookies</button>
            <button type="button" class="btn btn-outline-primary" data-panel="mysql-panel"
                    aria-controls="mysql-panel" aria-expanded="false">MySQL</button>
        </div>
    </header>

    <?php if ($submitted): ?>
        <div class="alert alert-success">
            <strong>Terima kasih, permohonan anda telah dihantar!</strong>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
        </div>
    <?php endif; ?>

    <form action="" method="post">
        <div class="mb-3">
            <label for="name" class="form-label">Nama:</label>
            <input type="text" id="name" name="name" class="form-control"
                   value="<?= htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?>" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Emel:</label>
            <input type="email" id="email" name="email" class="form-control"
                   value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>" required>
        </div>

        <div class="mb-3">
            <label for="message" class="form-label">Mesej:</label>
            <textarea id="message" name="message" class="form-control" rows="3" required><?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Hantar</button>
    </form>

    <section id="details-area" class="mt-4" hidden>
        <h2 class="h4">Form Details</h2>

        <div id="session-panel" class="card card-body mb-4" hidden>
            <h3 class="h5">Session</h3>
            <p class="mb-0">Anda telah membuka dashboard ini <?= (int) $_SESSION["dashboard_visits"] ?> kali dalam sesi ini.</p>
        </div>

        <div id="cookies-panel" class="card card-body mb-4" hidden>
            <h3 class="h5">Cookies</h3>
            <p id="cookie-status" class="mb-0">Maklumat borang yang disimpan dalam cookies akan dipulihkan ke ruangan Nama, Emel dan Mesej.</p>
        </div>

        <div id="mysql-panel" class="card card-body mb-4" hidden>
            <h3 class="h5">MySQL</h3>
            <?php if ($databaseError): ?>
                <p id="mysql-status" class="text-danger mb-0">Rekod tidak dapat dimuatkan. Sila pastikan MySQL berjalan dan pangkalan data db_borang tersedia.</p>
            <?php elseif (!$latestRecord): ?>
                <p id="mysql-status" class="mb-0">Belum ada rekod untuk dipulihkan.</p>
            <?php else: ?>
                <p id="mysql-status" class="mb-0">Klik MySQL untuk memulihkan rekod terkini ke ruangan borang.</p>
            <?php endif; ?>
        </div>
    </section>

    <script>
        const dashboardButtons = document.querySelectorAll("[data-panel]");
        const detailsArea = document.getElementById("details-area");
        const formFields = {
            name: document.getElementById("name"),
            email: document.getElementById("email"),
            message: document.getElementById("message")
        };
        const latestRecord = <?= $latestRecordJson ?>;
        const cookieExpiry = new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toUTCString();

        function saveFormCookies() {
            Object.entries(formFields).forEach(([key, field]) => {
                document.cookie = `form_${key}=${encodeURIComponent(field.value)}; expires=${cookieExpiry}; path=/borang_permohonan/; SameSite=Lax`;
            });
        }

        function readFormCookie(key) {
            const prefix = `form_${key}=`;
            const cookie = document.cookie.split("; ").find((item) => item.startsWith(prefix));
            return cookie ? decodeURIComponent(cookie.slice(prefix.length)) : null;
        }

        Object.values(formFields).forEach((field) => {
            field.addEventListener("input", saveFormCookies);
        });

        dashboardButtons.forEach((button) => {
            button.addEventListener("click", () => {
                detailsArea.hidden = false;

                dashboardButtons.forEach((otherButton) => {
                    const isActive = otherButton === button;
                    document.getElementById(otherButton.dataset.panel).hidden = !isActive;
                    otherButton.setAttribute("aria-expanded", String(isActive));
                    otherButton.classList.toggle("btn-primary", isActive);
                    otherButton.classList.toggle("btn-outline-primary", !isActive);
                });

                detailsArea.scrollIntoView({ behavior: "smooth", block: "nearest" });

                if (button.dataset.panel === "cookies-panel") {
                    let restoredFields = 0;
                    Object.entries(formFields).forEach(([key, field]) => {
                        const value = readFormCookie(key);
                        if (value !== null) {
                            field.value = value;
                            restoredFields++;
                        }
                    });

                    document.getElementById("cookie-status").textContent = restoredFields
                        ? "Maklumat borang daripada cookies telah dipulihkan."
                        : "Tiada maklumat borang yang disimpan dalam cookies.";
                } else if (button.dataset.panel === "mysql-panel" && latestRecord) {
                    Object.entries(formFields).forEach(([key, field]) => {
                        field.value = latestRecord[key];
                    });
                    document.getElementById("mysql-status").textContent =
                        "Rekod MySQL terkini telah dipulihkan ke ruangan borang.";
                }
            });
        });
    </script>
</body>
</html>