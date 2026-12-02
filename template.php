<?php
/** @var Comp_connexion_info $connexion_info */
/** @var Comp_menu_nav $menu_nav */
/** @var string $template_content */
?>
<!DOCTYPE html>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>0gaspi</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="template.css">
    </head>

    <body class="d-flex flex-column min-vh-100">
        <header class="bg-success text-white">
            <div class="container d-flex justify-content-between align-items-center py-2">
                <h1 class="h4 m-0">0gaspi</h1>
                <?php echo $connexion_info->affiche(); ?>
            </div>
            <nav class="container pb-2">
                <?php echo $menu_nav->affiche(); ?>
            </nav>
        </header>

        <main class="container py-4 flex-grow-1">
            <?php echo $template_content; ?>
        </main>

        <footer class="bg-light border-top py-3 text-center text-muted small">
            0gaspi – SAE 3.2 – Adam, Faris, Nathan, Aymane
        </footer>
        <script src="js/jquery-4.0.0.min.js"></script>
        <script src="js/recherche-offres.js"></script>
    </body>
</html>
