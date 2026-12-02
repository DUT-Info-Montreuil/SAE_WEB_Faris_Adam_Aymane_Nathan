<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>0Gachi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="template.css">
</head>

<body class="d-flex flex-column min-vh-100">
<?php if (empty($masquerNavigation)): ?>
    <header class="bg-success text-white">
        <div class="container d-flex justify-content-between align-items-center py-2">
            <h1 class="h4 m-0">0Gachi</h1>
            <?php if (!empty($connexion_info)): ?>
                <?php echo $connexion_info->affiche(); ?>
            <?php endif; ?>
        </div>
        <?php if (!empty($menu_nav)): ?>
            <nav class="container pb-2">
                <?php echo $menu_nav->affiche(); ?>
            </nav>
        <?php endif; ?>
    </header>
<?php endif; ?>

<main class="<?php echo !empty($masquerNavigation) ? 'flex-grow-1 d-flex flex-column' : 'container py-4 flex-grow-1'; ?>">
    <?php echo $template_content; ?>
</main>

<?php if (empty($masquerNavigation)): ?>
    <footer class="bg-light border-top py-3 text-center text-muted small">
        0Gachi – SAE 3.2 – Adam, Faris, Nathan, Aymane
    </footer>
<?php endif; ?>
</body>
</html>