<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 6 Navbar Examples</title>
    <?php $this->renderStyles(); ?>
</head>
<?php $this->renderBegin(); ?>
<main class="container py-4">
    <h1>Bootstrap 6 Navbars</h1>
    <nav class="mb-4" aria-label="Related examples">
        <a href="nav.php">Tabs and navs</a>
    </nav>

    <section class="mb-4">
        <h2>Responsive navbar with a menu</h2>
        <p>Narrow the window to open the navigation in a drawer.</p>
        <?= _r($this->responsiveNavbar); ?>
    </section>

    <section>
        <h2>Dark navbar with an always-available drawer</h2>
        <?= _r($this->drawerNavbar); ?>
    </section>
</main>
<?php $this->renderEnd(); ?>
</html>
