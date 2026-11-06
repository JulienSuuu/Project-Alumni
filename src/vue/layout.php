<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title><?= $titre ?? 'Alumni IUT' ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.2/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        }
        .flash-fixed-container .notification {
            pointer-events: auto;
        }
    </style>
</head>
<body>
<section class="section">
    <div class="container is-max-desktop">
        <div class="flash-fixed-container">
            <?php require __DIR__ . "/flash.php"; ?>
        </div>

        <?php
        /**
         * @var string $cheminCorpsVue
         */
        require __DIR__ . "/{$cheminCorpsVue}";
        ?>
    </div>
</section>
</body>
</html>