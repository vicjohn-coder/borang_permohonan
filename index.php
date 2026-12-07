<?php
include 'proses.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
</head>
<body class="container mt-5" style="max-width: 500px;">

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

</body>
</html>