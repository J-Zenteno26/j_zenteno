# ZentDigital Editorial v1.1 — ajustes de primera revisión

## Instalación
Extraer este ZIP en la raíz del proyecto que ya tiene aplicada la actualización Editorial v1.0, aceptando reemplazos. Mantener los recursos de `assets/img/projects/` originales: se utilizan para las capturas ampliadas. No borrar las carpetas existentes. No incluye credenciales ni backend.

## Cambios
- Hero sin fotografía: nombre, título y red generativa existente, sin cambiar su degradado. El acceso al contacto permanece en la navegación.
- Se recupera `sections/cases.php` del ZIP original en el nuevo partial editorial, con textos y composiciones de capturas originales. Orden: IngHERN, NexumCenter, CorattoPet, Kaleidos, Gestión comercial con Google Workspace (caso complementario original). Se conserva Más proyectos con los tres proyectos anteriores.
- Estilo del carrusel aislado en `projects.css`; navegación por botones, deslizamiento horizontal y teclado. Capturas optimizadas en WebP, originales en diálogo ampliado.
- Fotografía del hero anterior trasladada a Ingeniería; segunda fotografía original en Empresa. Ambas con recorte CSS, sin generación artificial.
- Estudio geométrico original animado con SVG y JS nativo; pausa independiente, pausa fuera de pantalla, visibilidad de pestaña y movimiento reducido.
- Cinco placeholders y tres FAQ recuperados de la sección original de contacto.
- No se modifica backend, analítica, rutas secundarias ni configuración de seguridad.

## Pruebas
PHP y JS sin errores de sintaxis. Chromium/Playwright sobre HTML renderizado por PHP e incorporando los recursos locales: 320, 360, 390, 430, 768, 1024, 1366, 1440, 1920 px. Sin desbordamiento horizontal de página ni de bloques principales. Navegación del carrusel y diálogo por teclado comprobados en las nueve resoluciones; FAQ comprobado a 390, 768 y 1366; dos animaciones y pausa/reanudación comprobadas en 1366. Las fuentes externas no se cargaron en el entorno de prueba; se utiliza fallback en capturas. No se verificó envío real de correo/reCAPTCHA ni Safari o dispositivos físicos. En el video del usuario aparece aviso de reCAPTCHA de dominio no válido en localhost: debe usarse una configuración de prueba autorizada si se desea validar envío local.
