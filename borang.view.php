<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body class="container mt-5 app-container">

    <header class="mb-4">
        <h1 class="h2 app-title">Dashboard</h1>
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
            <strong><?= htmlspecialchars($submitted, ENT_QUOTES, "UTF-8") ?></strong>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
        </div>
    <?php endif; ?>

    <div id="js-error" class="alert alert-danger d-none" role="alert"></div>

    <form id="application-form" action="" method="post" class="form-card">
        <input type="hidden" id="record_id" name="record_id"
               value="<?= htmlspecialchars($record_id, ENT_QUOTES, "UTF-8") ?>">

        <div id="mode-indicator" class="badge bg-info text-dark mb-3 d-none">
            Mod Kemas Kini Rekod
        </div>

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

        <div class="d-flex gap-2">
            <button type="submit" id="submit-btn" class="btn btn-primary">Hantar</button>
            <button type="button" id="reset-btn" class="btn btn-outline-secondary">Rekod Baharu</button>
        </div>
    </form>

    <section id="details-area" class="mt-4" hidden>
        <h2 class="h4">Form Details</h2>

        <div id="session-panel" class="card card-body mb-4 info-panel" hidden>
            <h3 class="h5">Session</h3>
            <p class="mb-0">Anda telah membuka dashboard ini <?= (int) $_SESSION["dashboard_visits"] ?> kali dalam sesi ini.</p>
        </div>

        <div id="cookies-panel" class="card card-body mb-4 info-panel" hidden>
            <h3 class="h5">Cookies</h3>
            <p id="cookie-status" class="mb-0">Maklumat borang yang disimpan dalam cookies akan dipulihkan ke ruangan Nama, Emel dan Mesej.</p>
        </div>

        <div id="mysql-panel" class="card card-body mb-4 info-panel"
             data-latest-record="<?= htmlspecialchars($latestRecordJson, ENT_QUOTES, "UTF-8") ?>" hidden>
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

    <script src="script.js" defer></script>
</body>
</html>