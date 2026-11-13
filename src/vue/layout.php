<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre ?? 'Alumni IUT', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.2/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/charte.css">
    <style>
        .flash-fixed-container {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 600px;
            padding: 0 15px;
            pointer-events: none;
            z-index: 1000;
        }
        .flash-fixed-container .notification {
            pointer-events: auto;
        }
    </style>
</head>
<body>
<main class="main-content section">
    <div class="container is-max-desktop">
        <div class="flash-fixed-container">
            <?php require __DIR__ . "/flash.php"; ?>
        </div>
        <?php
        require __DIR__ . "/{$cheminCorpsVue}";
        ?>
    </div>
</main>
<footer class="footer footer-charte py-5 mt-auto">
    <div class="content has-text-centered is-size-7">
        <p>
            <strong style="color: #202733;">Plateforme Alumni</strong> — IUT de Montpellier-Sète &copy; <?= date('Y') ?><br>
            Réalisé en BUT Informatique (SAÉ 3.A).
        </p>
    </div>
</footer>
</body>
</html>