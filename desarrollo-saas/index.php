<?php
$commercial = json_decode(<<<'JSON'
{
  "label": "Desarrollo SaaS",
  "headline": "Arquitectura SaaS para productos que crecen.",
  "intro": "Diseñamos plataformas con una estructura capaz de evolucionar: datos, organizaciones, permisos, reglas e integraciones.",
  "problem": [
    "Un SaaS no se sostiene con pantallas sueltas.",
    "Definimos qué resuelve el producto, para quién existe y qué flujo sostiene antes de decidir pantallas o funcionalidades."
  ],
  "areaTitle": "Construir un producto, no solo una aplicación.",
  "areas": [
    [
      "Modelo y operación primero",
      "Definimos qué resuelve el producto, para quién existe y qué flujo sostiene."
    ],
    [
      "Arquitectura que pueda evolucionar",
      "Módulos, entidades, servicios y reglas organizados para crecer."
    ],
    [
      "Experiencia consistente por rol",
      "Roles, permisos y contexto determinan qué ve y qué puede hacer cada usuario."
    ],
    [
      "Evolución como parte del producto",
      "Incorporar módulos, integraciones y reglas sin romper lo que ya funciona."
    ]
  ],
  "methodTitle": "La escala empieza en la arquitectura.",
  "steps": [
    [
      "Arquitectura",
      "Módulos y responsabilidades."
    ],
    [
      "Datos",
      "Entidades, relaciones, trazabilidad y aislamiento."
    ],
    [
      "Reglas",
      "Estados, permisos y validaciones."
    ],
    [
      "Servicios",
      "APIs, pagos, notificaciones y documentos."
    ],
    [
      "Experiencia",
      "Interfaces y flujos según rol, contexto y tarea."
    ]
  ],
  "cases": [
    {
      "name": "Kaleidos",
      "description": "Sistema de gestión clínica que reúne agenda, reservas, pacientes, recordatorios y pagos en un mismo flujo de atención.",
      "status": "En producción",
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
    },
    {
      "name": "NexumCenter",
      "description": "Plataforma industrial orientada a la integridad de activos y la seguridad de procesos, que integra la gestión de información técnica, el seguimiento del cumplimiento y la trazabilidad documental dentro de una arquitectura multi-organización.",
      "status": "En desarrollo",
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
    }
  ],
  "title": "Desarrollo SaaS y Plataformas a Medida en Chile | ZentDigital",
  "description": "Diseño y desarrollo de plataformas SaaS: arquitectura, modelado de datos, roles, reglas de negocio, integraciones y evolución de producto.",
  "canonical": "https://zentdigital.cl/desarrollo-saas/",
  "schemas": [
    {
      "@context": "https://schema.org",
      "@type": "Service",
      "name": "Desarrollo SaaS y plataformas a medida",
      "serviceType": "Desarrollo de software SaaS",
      "provider": {
        "@type": "Organization",
        "name": "ZentDigital",
        "url": "https://zentdigital.cl/"
      },
      "areaServed": "Chile",
      "url": "https://zentdigital.cl/desarrollo-saas/",
      "description": "Diseño y desarrollo de plataformas SaaS con arquitectura, modelado de datos, roles, reglas de negocio e integraciones."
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
          "name": "Desarrollo SaaS",
          "item": "https://zentdigital.cl/desarrollo-saas/"
        }
      ]
    }
  ]
}
JSON
, true, 512, JSON_THROW_ON_ERROR);
require __DIR__.'/../sections/editorial/commercial.php';
