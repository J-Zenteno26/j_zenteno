<?php
$commercial = json_decode(<<<'JSON'
{
  "label": "Software a medida",
  "headline": "Software a medida para empresas e industrias.",
  "intro": "Diseñamos y desarrollamos sistemas que responden a la estructura, los procesos y las reglas de negocio de cada organización.",
  "problem": [
    "La estructura antes que la herramienta.",
    "Cuando los procesos, datos y reglas de una organización no encajan en herramientas genéricas, un sistema propio permite modelar la operación sin forzarla a un flujo ajeno."
  ],
  "areaTitle": "Qué desarrollamos.",
  "areas": [
    [
      "Sistemas de gestión empresarial",
      "Procesos comerciales, administrativos y operacionales conectados."
    ],
    [
      "Plataformas operacionales e industriales",
      "Información técnica, activos, cumplimiento y trazabilidad."
    ],
    [
      "Sistemas de información técnica",
      "Entidades, relaciones, documentos y reglas de validación."
    ],
    [
      "Integraciones y automatización",
      "Intercambio de datos y reducción de tareas repetitivas."
    ]
  ],
  "methodTitle": "El enfoque de ingeniería.",
  "steps": [
    [
      "Modelado",
      "Entender entidades, relaciones y flujos."
    ],
    [
      "Arquitectura",
      "Separar módulos y responsabilidades."
    ],
    [
      "Reglas de negocio",
      "Definir estados, permisos y validaciones."
    ],
    [
      "Integración",
      "Conectar sistemas y fuentes de información."
    ],
    [
      "Evolución",
      "Construir una base mantenible."
    ]
  ],
  "cases": [
    {
      "name": "IngHERN",
      "description": "Plataforma que conecta la gestión comercial, operacional y documental de servicios de ingeniería, relacionando organizaciones, plantas, cotizaciones y servicios.",
      "status": "En producción",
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
  "title": "Software a medida en Chile | ZentDigital",
  "description": "Diseño y desarrollo de software a medida para empresas e industrias: arquitectura, datos, procesos e integraciones.",
  "canonical": "https://zentdigital.cl/software-a-medida/",
  "schemas": []
}
JSON
, true, 512, JSON_THROW_ON_ERROR);
require __DIR__.'/../sections/editorial/commercial.php';
