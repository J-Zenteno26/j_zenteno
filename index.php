<?php
$pageTitle = $pageTitle ?? 'ZentDigital · Empresa de ingeniería de software';
$pageDescription = $pageDescription ?? 'ZentDigital es una empresa de ingeniería de software enfocada en arquitectura, modelado de datos, sistemas a medida, SaaS e integraciones para operaciones reales.';
$canonical = $canonical ?? 'https://zentdigital.cl/';
$heroTitle = $heroTitle ?? 'Ingeniería de software para empresas e industrias.';
$pageKind = 'home';
?>
<?php require __DIR__.'/sections/editorial/document-start.php'; ?>
<?php require __DIR__.'/sections/editorial/header.php'; ?>
<main id="main">
<?php foreach (['hero','projects','in-progress','engineering','process','company','contact'] as $section) { require __DIR__.'/sections/editorial/'.$section.'.php'; } ?>
</main>
<?php require __DIR__.'/sections/editorial/footer.php'; ?>
</body>
</html>
