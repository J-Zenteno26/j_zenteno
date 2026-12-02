<?php
$commercial = json_decode(<<<'JSON'
{
  "label": "Desarrollo ecommerce",
  "headline": "Un ecommerce debe vender. Y sostener la operación.",
  "intro": "Desarrollamos comercio electrónico conectado al catálogo, inventario, pagos, pedidos, logística y administración.",
  "problem": [
    "El checkout es solo una parte del ecommerce.",
    "Cuando una tienda crece, el problema deja de ser mostrar productos y pasa a ser mantener sincronizados los procesos que ocurren después del clic."
  ],
  "areaTitle": "Conectar la operación completa.",
  "areas": [
    [
      "Catálogo e inventario",
      "Productos, variantes, presentaciones, stock, lotes y disponibilidad."
    ],
    [
      "Pago y pedido",
      "Confirmación de pago, pedido trazable y reglas de operación."
    ],
    [
      "Administración y logística",
      "Preparación, despacho, alertas y control interno."
    ]
  ],
  "methodTitle": "La venta recorre todo el sistema.",
  "steps": [
    [
      "Catálogo",
      "Producto, presentación y disponibilidad."
    ],
    [
      "Carrito",
      "Selección, datos y validaciones."
    ],
    [
      "Pago",
      "Confirmación y registro transaccional."
    ],
    [
      "Operación",
      "Stock, preparación y despacho."
    ]
  ],
  "cases": [
    {
      "name": "CorattoPet",
      "description": "Ecosistema de comercio electrónico desarrollado a medida, que integra la operación comercial, el control de inventario, la gestión logística y herramientas de cálculo nutricional en una misma plataforma.",
      "status": "En producción",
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
    }
  ],
  "title": "Desarrollo Ecommerce a Medida en Chile | ZentDigital",
  "description": "Desarrollo ecommerce a medida conectado a inventario, pagos, pedidos, logística y administración. Ingeniería de software para comercio digital en Chile.",
  "canonical": "https://zentdigital.cl/desarrollo-ecommerce/",
  "schemas": [
    {
      "@context": "https://schema.org",
      "@type": "Service",
      "name": "Desarrollo ecommerce a medida",
      "serviceType": "Desarrollo de ecommerce",
      "provider": {
        "@type": "Organization",
        "name": "ZentDigital",
        "url": "https://zentdigital.cl/"
      },
      "areaServed": "Chile",
      "url": "https://zentdigital.cl/desarrollo-ecommerce/",
      "description": "Desarrollo ecommerce conectado a catálogo, inventario, pagos, pedidos, logística y administración."
    },
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "ZentDigital",
          "item": "https://zentdigital.cl/"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "Desarrollo Ecommerce",
          "item": "https://zentdigital.cl/desarrollo-ecommerce/"
        }
      ]
    }
  ]
}
JSON
, true, 512, JSON_THROW_ON_ERROR);
require __DIR__.'/../sections/editorial/commercial.php';
