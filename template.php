<?php
/** @var Comp_connexion_info $connexion_info */
/** @var Comp_menu_nav $menu_nav */
/** @var string $template_content */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>0gaspi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <link rel="stylesheet" href="template.css">
</head>

<body style="margin-top: 0; margin-bottom: 0; margin-left: 0; margin-right: 0; background-color: #e6e7e6; min-height: 100dvh; display: flex; flex-direction: column;">
<main style="flex-grow: 1; display: flex; flex-direction: column; width: 100%;">
    <?php echo $template_content; ?>
</main>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script src="js/jquery-4.0.0.min.js"></script>
<script src="js/carte-offres.js"></script>
<script src="js/recherche-offres.js"></script>
</body>
</html>