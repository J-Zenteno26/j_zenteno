<header class="site-header" id="header">
  <div class="shell header-inner">
    <a class="brand" href="/" aria-label="ZentDigital, inicio"><img src="/assets/img/editorial/symbol-gold.png" alt="" width="36" height="36"><span>ZentDigital</span></a>
    <button type="button" class="nav-toggle" aria-controls="navmenu" aria-expanded="false" hidden><span>Menú</span><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 8h18M3 16h18"/></svg></button>
    <nav id="navmenu" class="site-nav" aria-label="Navegación principal">
      <a href="<?= ($pageKind ?? 'home') === 'home' ? '' : '/' ?>#cases">Proyectos</a><a href="<?= ($pageKind ?? 'home') === 'home' ? '' : '/' ?>#engineering">Ingeniería</a><a href="<?= ($pageKind ?? 'home') === 'home' ? '' : '/' ?>#company">Empresa</a><a class="button button-small" href="<?= ($pageKind ?? 'home') === 'home' ? '' : '/' ?>#contact">Conversemos <span aria-hidden="true">↗</span></a>
    </nav>
  </div>
</header>
