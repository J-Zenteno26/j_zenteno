# ZentDigital — primera versión editorial

## Instalación local
Este ZIP es un paquete incremental para el ZIP original `zentdigital.zip` (commit a2653158199c503e9ee61f981856fe3a28010867). Extraer en la raíz del proyecto, donde está `index.php`, aceptando reemplazar los archivos. No eliminar la carpeta `forms`, `src`, `assets` ni las páginas existentes. En PowerShell, desde la raíz del proyecto: `php -S localhost:8000`. Abrir http://localhost:8000/. No abrir directamente el PHP con doble clic. No requiere npm, Composer ni nuevas librerías.

## Cambios
- Portada: seis secciones PHP en `sections/editorial`, navegación y pie, fotografías reales optimizadas, cuatro proyectos seleccionados, formulario y galería ampliable.
- CSS aislado en `assets/css/editorial/` (tokens, base, layout, components, home, motion), diseño mobile-first, Grid, Flexbox, clamp y container query para el formulario. CSS anterior intacto para páginas secundarias.
- Canvas 2D en `assets/js/animations/network.js`: degradado de marfil a dorado, sin línea central, movimiento y parallax sutil, densidad y DPR adaptados, pausa por visibilidad y preferencia de movimiento, botón pausa/reanudación. Interacción táctil no requerida.
- Isotipo original recortado y recoloreado sin redibujarlo. Fotografía original 20260908_201101.webp recortada y optimizada. Capturas originales del repositorio, sin imágenes generadas.
- Se mantiene el GTM existente, metadatos y sitemap; la ruta software-a-medida se corrige para compartir plantilla con canonical y título propios. Páginas SaaS, ecommerce y legales existentes siguen disponibles, con sus estilos anteriores. No se reescribieron sus contenidos.
- El formulario conserva nombres de campos, acción, método, clave pública y contrato de respuesta OK. Carga reCAPTCHA al acercarse al formulario, en tamaño compacto. No se modifica el backend SMTP ni se envían correos reales durante las pruebas.

## Pruebas ejecutadas
PHP CLI: sintaxis correcta de 10 archivos nuevos/modificados. Node: sintaxis correcta de dos módulos JS. Servidor PHP local: 200 en las siete rutas del sitemap. Chromium/Playwright: documento renderizado por PHP con CSS, JS e imágenes locales incrustados en el contexto de prueba (el navegador de este entorno bloquea navegación directa y recursos externos). Nueve viewports: 320x568, 360x800, 390x844, 430x932, 768x1024, 1024x768, 1366x768, 1440x900, 1920x1080: sin scroll horizontal ni desbordamiento de las seis secciones, titulares, botones y campos. Inspección visual de capturas a 390 y 1366, vista general de escritorio. Navegación móvil y Escape; diálogo de captura y Escape; cambio de fotogramas de Canvas, pausa y reanudación; envío con CAPTCHA y fetch simulados. Contraste de texto papel/violeta 5.51:1, carbón/dorado 8.41:1, carbón/papel 12.62:1, texto secundario/papel 5.54:1. Dorado/violeta 3.67:1, reservado a gráficos y marca grande. No constituye auditoría WCAG completa.

## Pendiente antes de publicar
- Verificar Baloo 2 y DM Sans con conexión real a Google Fonts (capturas de QA usan fuentes de respaldo, por limitación de red). Validar Safari/iOS y equipos físicos, CAPTCHA real, envío SMTP, Analytics/GTM y dominios de producción. No se ha desplegado ningún archivo.
- Confirmar autorización y ausencia de datos confidenciales en las capturas y fotografía del workspace antes de publicación.
- Se detectaron credenciales SMTP y secreto reCAPTCHA en archivos PHP del ZIP original. Este paquete no copia esos archivos. Rotar ambos secretos, moverlos a variables de entorno o configuración privada fuera de la raíz pública y revisar el historial del repositorio. No subir la versión original a repositorios públicos. El backend se mantiene intacto para evitar romper producción.
- La nueva identidad se limita a la portada y software-a-medida en esta primera versión. Las otras páginas mantienen diseño anterior; no se verificó su responsive completo.
