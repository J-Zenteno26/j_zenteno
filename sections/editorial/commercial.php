<?php
$pageKind = 'commercial';
$pageTitle = $commercial['title'];
$pageDescription = $commercial['description'];
$canonical = $commercial['canonical'];
$pageStructuredData = $commercial['schemas'];
$esc = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
require __DIR__.'/document-start.php';
require __DIR__.'/header.php';
?>
<main id="main" class="commercial-page">
<section class="section commercial-hero"><div class="shell editorial-split">
 <div class="section-intro"><a class="eyebrow commercial-back" href="/">← ZentDigital / <?= $esc($commercial['label']) ?></a><h1><?= $esc($commercial['headline']) ?></h1></div>
 <div class="commercial-hero-copy"><p><?= $esc($commercial['intro']) ?></p><a class="button" href="/#contact">Conversemos <span aria-hidden="true">↗</span></a></div>
</div></section>
<section class="section commercial-problem"><div class="shell editorial-split">
 <header class="section-intro"><p class="eyebrow">01 / El problema</p><h2><?= $esc($commercial['problem'][0]) ?></h2></header>
 <p class="commercial-lead"><?= $esc($commercial['problem'][1]) ?></p>
</div></section>
<section class="section commercial-areas"><div class="shell editorial-split">
 <header class="section-intro"><p class="eyebrow">02 / Capacidades</p><h2><?= $esc($commercial['areaTitle']) ?></h2></header>
 <div class="commercial-list"><?php foreach($commercial['areas'] as $i=>$item): ?><article><span class="eyebrow"><?= sprintf('%02d',$i+1) ?></span><div><h3><?= $esc($item[0]) ?></h3><p><?= $esc($item[1]) ?></p></div></article><?php endforeach; ?></div>
</div></section>
<section class="section commercial-method"><div class="shell editorial-split">
 <header class="section-intro"><p class="eyebrow">03 / Enfoque</p><h2><?= $esc($commercial['methodTitle']) ?></h2></header>
 <div class="commercial-list"><?php foreach($commercial['steps'] as $i=>$item): ?><article><span class="eyebrow"><?= sprintf('%02d',$i+1) ?></span><div><h3><?= $esc($item[0]) ?></h3><p><?= $esc($item[1]) ?></p></div></article><?php endforeach; ?></div>
</div></section>
<section class="section commercial-cases"><div class="shell"><header class="section-intro"><p class="eyebrow">04 / Experiencia aplicada</p><h2>Sistemas que funcionan.</h2></header>
 <?php foreach($commercial['cases'] as $case): ?><article class="commercial-case"><div class="commercial-case-copy"><p class="eyebrow"><?= $esc($case['status']) ?></p><h3><?= $esc($case['name']) ?></h3><p><?= $esc($case['description']) ?></p><a class="text-link" href="<?= $esc($case['url']) ?>" target="_blank" rel="noopener noreferrer">Visitar sitio ↗</a></div><figure><img src="/assets/img/editorial/portfolio/<?= $esc($case['images'][0][0]) ?>.webp" alt="<?= $esc($case['images'][0][1]) ?> de <?= $esc($case['name']) ?>" loading="lazy" decoding="async"><figcaption><?= $esc($case['images'][0][1]) ?> · Archivo propio</figcaption></figure></article><?php endforeach; ?>
 <a class="text-link" href="/#cases">Ver todos los proyectos ↗</a>
</div></section>
<section class="section commercial-close"><div class="shell editorial-split"><h2>Construyamos sobre una base sólida.</h2><div><p>Cuéntanos qué necesita resolver tu organización.</p><a class="button" href="/#contact">Hablemos del proyecto <span aria-hidden="true">↗</span></a></div></div></section>
<nav class="shell commercial-related" aria-label="Otros servicios"><a class="text-link" href="/software-a-medida/">Software a medida ↗</a><a class="text-link" href="/desarrollo-saas/">Desarrollo SaaS ↗</a><a class="text-link" href="/desarrollo-ecommerce/">Desarrollo ecommerce ↗</a></nav>
</main>
<?php require __DIR__.'/footer.php'; ?>
</body></html>
