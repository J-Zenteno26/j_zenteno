<?php
$zdPortfolio = json_decode(<<<'JSON'
[
  {
    "id": "inghern",
    "name": "IngHERN",
    "category": "Gestión empresarial · Ingeniería",
    "logo": "icon-inghern",
    "status": "En producción",
    "description": "Plataforma que conecta la gestión comercial, operacional y documental de servicios de ingeniería, relacionando organizaciones, plantas, cotizaciones y servicios.",
    "tech": "Gestión multi-planta · Ciclo comercial · Trazabilidad documental",
    "url": "https://inghern.com/",
    "images": [
      [
        "inghern-perfil-organizacion",
        "Perfil de organización"
      ],
      [
        "inghern-cotizaciones",
        "Cotizaciones"
      ],
      [
        "inghern-servicios",
        "Servicios"
      ],
      [
        "inghern-biblioteca",
        "Biblioteca documental"
      ],
      [
        "inghern-referencias-precio",
        "Referencias de precio"
      ],
      [
        "inghern-mobile",
        "Sitio público móvil"
      ]
    ]
  },
  {
    "id": "nexum",
    "name": "NexumCenter",
    "category": "Software industrial · AIM / PSM",
    "logo": "nexum",
    "status": "En desarrollo",
    "description": "Plataforma industrial orientada a la integridad de activos y la seguridad de procesos, que integra la gestión de información técnica, el seguimiento del cumplimiento y la trazabilidad documental dentro de una arquitectura multi-organización.",
    "tech": "Modelado dinámico de activos · Control de integridad · Requisitos configurables · Versionado documental",
    "url": "https://www.nexumcenter.com/",
    "images": [
      [
        "nexum-catalogo-activos",
        "Catálogo técnico de activos"
      ],
      [
        "nexum-inventario-activos",
        "Inventario de activos"
      ],
      [
        "nexum-organizaciones",
        "Organizaciones y estructura operacional"
      ],
      [
        "nexum-requisitos-cumplimiento",
        "Requisitos y cumplimiento"
      ],
      [
        "nexum-documentos",
        "Gestión documental y versionado"
      ]
    ]
  },
  {
    "id": "coratto",
    "name": "CorattoPet",
    "category": "Comercio electrónico · Operación",
    "logo": "coratto",
    "status": "En producción",
    "description": "Ecosistema de comercio electrónico desarrollado a medida, que integra la operación comercial, el control de inventario, la gestión logística y herramientas de cálculo nutricional en una misma plataforma.",
    "tech": "Inventario transaccional · Sistema de despacho propio · Reglas comerciales dinámicas · Calculadora nutricional",
    "url": "https://www.corattopet.cl/",
    "images": [
      [
        "corattopet-inventario",
        "Inventario"
      ],
      [
        "corattopet-despacho",
        "Sistema de despacho"
      ],
      [
        "corattopet-descuentos",
        "Promociones"
      ],
      [
        "corattopet-pedidos",
        "Pedidos"
      ],
      [
        "coratto-home",
        "Tienda pública"
      ],
      [
        "coratto-catalogo",
        "Catálogo"
      ],
      [
        "coratto-mobile",
        "Tienda móvil"
      ]
    ]
  },
  {
    "id": "kaleidos",
    "name": "Kaleidos",
    "category": "Software clínico · Gestión",
    "logo": "kaleidos",
    "status": "En producción",
    "description": "Sistema de gestión clínica que reúne agenda, reservas, pacientes, recordatorios y pagos en un mismo flujo de atención.",
    "tech": "Agenda y reservas · Automatización de recordatorios · Gestión clínica",
    "url": "https://centrokaleidos.cl/",
    "images": [
      [
        "kaleidos-agenda-desktop",
        "Agenda semanal"
      ],
      [
        "kaleidos-login",
        "Acceso al sistema"
      ]
    ]
  }
]
JSON
, true);
$zdEsc = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
$zdRenderGallery = static function(array $project) use ($zdEsc) { ?>
   <div class="portfolio-gallery" data-gallery>
    <?php $first=$project['images'][0]; ?>
    <button type="button" class="portfolio-stage" data-stage aria-label="Ampliar <?= $zdEsc($first[1]) ?>"><img src="/assets/img/editorial/portfolio/<?= $zdEsc($first[0]) ?>.webp" alt="<?= $zdEsc($first[1]) ?>" loading="lazy" decoding="async" data-stage-image><span aria-hidden="true" class="portfolio-expand">↗</span></button>
    <div class="portfolio-gallery-meta"><span data-image-label aria-live="polite"><?= $zdEsc($first[1]) ?></span><span data-image-counter>01 / <?= str_pad((string)count($project['images']),2,'0',STR_PAD_LEFT) ?></span></div>
    <div class="portfolio-thumbs" aria-label="Capturas de <?= $zdEsc($project['name']) ?>">
    <?php foreach($project['images'] as $j=>$screen): ?><button type="button" data-image-index="<?= $j ?>" data-image="/assets/img/editorial/portfolio/<?= $zdEsc($screen[0]) ?>.webp" data-label="<?= $zdEsc($screen[1]) ?>" aria-label="Ver <?= $zdEsc($screen[1]) ?>" aria-pressed="<?= $j===0?'true':'false' ?>"><img src="/assets/img/editorial/portfolio/<?= $zdEsc($screen[0]) ?>.webp" alt="" loading="lazy" decoding="async"></button><?php endforeach; ?>
    </div>
   </div>
<?php };
$zdWorkspace = [
 'name' => 'Gestión comercial',
 'images' => [
  ['workspace-dashboard','Dashboard financiero y operativo'],
  ['workspace-calendar','Entregas en Google Calendar'],
  ['workspace-pedidos','Registro de pedidos']
 ]
];
?>
<section id="cases" class="section projects zd-portfolio" aria-labelledby="projects-title" data-portfolio>
 <div class="shell">
  <header class="portfolio-head"><div><span class="eyebrow"><?= $zdEsc($casesEyebrow ?? '01 / Proyectos seleccionados') ?></span><h2 id="projects-title">Sistemas que funcionan.</h2></div><p>Software desarrollado para operaciones reales.</p></header>
  <div class="portfolio-tabs" data-portfolio-tabs aria-label="Seleccionar proyecto">
   <?php foreach($zdPortfolio as $i=>$project): ?><button type="button" id="zd-tab-<?= $zdEsc($project['id']) ?>" data-project-index="<?= $i ?>"><?= $zdEsc($project['name']) ?></button><?php endforeach; ?>
  </div>
  <?php foreach($zdPortfolio as $i=>$project): ?>
  <article class="portfolio-panel" id="zd-panel-<?= $zdEsc($project['id']) ?>" data-portfolio-panel>
   <div class="portfolio-copy">
    <p class="portfolio-category"><?= $zdEsc($project['category']) ?></p>
    <div class="portfolio-brand"><img src="/assets/img/editorial/portfolio/logo-<?= $zdEsc($project['logo']) ?>.webp" width="56" height="56" alt="" loading="lazy"><h3><?= $zdEsc($project['name']) ?></h3></div>
    <p class="portfolio-summary"><?= $zdEsc($project['description']) ?></p>
    <p class="portfolio-tech"><?= $zdEsc($project['tech']) ?></p>
    <div class="portfolio-meta"><span class="portfolio-status"><?= $zdEsc($project['status']) ?></span><a href="<?= $zdEsc($project['url']) ?>" target="_blank" rel="noopener noreferrer" class="portfolio-cta">Visitar sitio <span aria-hidden="true">↗</span></a></div>
   </div>
   <?php $zdRenderGallery($project); ?>
  </article>
  <?php endforeach; ?>
  <details class="portfolio-more">
   <summary>Otros proyectos desarrollados <span>Trabajos anteriores y soluciones complementarias</span></summary>
   <article class="portfolio-panel portfolio-workspace" aria-labelledby="workspace-title">
    <div class="portfolio-copy">
     <p class="portfolio-category">Automatización comercial · Google Workspace</p>
     <div class="portfolio-brand"><img src="/assets/img/editorial/portfolio/logo-google.webp" width="56" height="56" alt="" loading="lazy"><h3 id="workspace-title">Gestión comercial</h3></div>
     <p class="portfolio-workspace-subtitle">con Google Workspace</p>
     <p class="portfolio-summary">Solución adaptable para registrar pedidos y abonos, controlar gastos, saldos pendientes y fondos de insumos, y organizar entregas integradas a Google Calendar.</p>
     <p class="portfolio-tech">Google Sheets · Apps Script · Google Calendar</p>
     <div class="portfolio-meta"><span class="portfolio-status">Proyecto entregado · GiiCookies</span><a class="portfolio-cta" href="#contact">Consultar por esta solución <span aria-hidden="true">↗</span></a></div>
    </div>
    <?php $zdRenderGallery($zdWorkspace); ?>
   </article>
   <div class="portfolio-other-list">
    <article><img src="/assets/img/editorial/portfolio/hern-propiedades.webp" alt="Vista del sitio Hern Propiedades" loading="lazy" decoding="async"><div class="portfolio-other-copy"><p class="portfolio-category">Sitio inmobiliario</p><h3>Hern Propiedades</h3><p>Experiencia web orientada a presentar propiedades y facilitar el contacto con potenciales clientes.</p><a class="portfolio-cta" href="https://hernpropiedades.cl/" target="_blank" rel="noopener noreferrer">Visitar sitio <span aria-hidden="true">↗</span></a></div></article>
    <article><img src="/assets/img/editorial/portfolio/pimppita.webp" alt="Vista del ecommerce La Pimpita" loading="lazy" decoding="async"><div class="portfolio-other-copy"><p class="portfolio-category">Ecommerce</p><h3>La Pimpita</h3><p>Catálogo, carrito y flujo de compra para un emprendimiento de productos preparados y regalos.</p><span class="portfolio-status">Proyecto anterior</span></div></article>
    <article><img src="/assets/img/editorial/portfolio/recepapp.webp" alt="Vista de la aplicación ReceApp" loading="lazy" decoding="async"><div class="portfolio-other-copy"><p class="portfolio-category">Aplicación de gestión</p><h3>ReceApp</h3><p>Aplicación para registrar clientes, ítems y pedidos en un flujo operativo simple y centralizado.</p><span class="portfolio-status">Proyecto de aplicación</span></div></article>
   </div>
  </details>
 </div>
 <dialog class="portfolio-dialog" data-portfolio-dialog aria-label="Captura ampliada"><button type="button" data-close aria-label="Cerrar captura ampliada">×</button><figure><img alt="" data-dialog-image><figcaption data-dialog-caption></figcaption></figure></dialog>
</section>
