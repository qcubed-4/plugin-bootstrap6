<?php
$layouts = [
    'forms1' => 'Responsive grid',
    'forms2' => 'Inline groups',
    'forms3' => 'Horizontal form',
    'forms4' => 'Two-column horizontal form',
    'forms5' => 'Name and address groups',
    'forms6' => 'Advanced form controls',
];
$layout = basename($this->HtmlIncludeFilePath, '.tpl.php');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 6 Form Examples</title>
    <?php $this->renderStyles(); ?>
</head>
<?php $this->renderBegin(); ?>
<main class="container py-4">
    <h1>Bootstrap 6 Form Examples</h1>
    <nav class="d-flex flex-wrap gap-3 mb-4" aria-label="Form layouts">
        <?php foreach ($layouts as $name => $title) { ?>
            <a href="?formName=<?= $name ?>"<?= $name === $layout ? ' aria-current="page"' : '' ?>><?= $title ?></a>
        <?php } ?>
    </nav>

    <h2 class="mb-3"><?= $layouts[$layout] ?></h2>
