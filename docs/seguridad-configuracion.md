# Fase 01: configuración privada y seguridad

## Cambios y arquitectura

- `src/PrivateConfig.php` es el único cargador: lee una vez `dirname(raíz del sitio)/private/zentdigital-env.php`, después consulta `getenv`. Conserva el mecanismo anterior basado en `putenv` y permite variables del proceso cuando no hay archivo. No carga `.env`.
- `src/GoogleOAuth.php` y `src/GoogleBusinessProfile.php` comparten ese acceso. No cambian las variables, autenticación, endpoints, rutas de tokens ni caché de Google.
- `src/ContactForm.php` valida entradas antes de usar servicios externos. Sus dependencias sustituibles permiten pruebas sin red. `forms/contact.php` adapta HTTP y mantiene exactamente `OK` al enviar.
- SMTP conserva PHPMailer, autenticación, STARTTLS y puerto configurable (587 en la plantilla). TLS verifica certificado y hostname; no se admiten certificados autofirmados. SMTP tiene tiempos de espera de 10 segundos por operación; no es un límite global del envío. reCAPTCHA usa POST HTTPS, conexión de 3 segundos y solicitud de 8 segundos, sin redirecciones.
- Errores públicos genéricos, sin ErrorInfo, excepciones, rutas ni valores privados. Los campos interpolados en el correo HTML se escapan.
- `.gitignore` excluye configuración local, tokens, cachés, claves, logs y respaldos habituales. Esto no protege archivos ya versionados ni sustituye almacenarlos fuera del directorio público.

## Hallazgos

- `forms/contact.php`: contraseña y usuario SMTP, configuración de transporte/destinatarios y secreto privado de reCAPTCHA incrustados. Retirados del código.
- El secreto de reCAPTCHA se enviaba en la URL de verificación, susceptible de quedar en registros. Ahora se envía en el cuerpo POST.
- Verificación externa sin timeout y errores internos de PHPMailer expuestos: corregidos.
- Entradas de tipo array podían provocar errores PHP; ahora se rechazan. Campos de correo HTML sin escape: corregidos.
- `hashpw.php`: tamaño cero y sin referencias detectadas antes de eliminarlo.
- `forms/newsletter.php`: formulario heredado sin referencias activas encontradas, con datos de ejemplo y dependencia de PHP Email Form. Puede retirarse tras confirmar que ningún cliente externo lo usa; se conserva en esta fase.
- `google/business-profile/diagnostic/index.php`: diagnóstico administrativo activo protegido con HTTPS y HTTP Basic, sin secretos en su salida. Se conserva.
- Las claves detectadas en atributos de reCAPTCHA de las páginas son públicas y se conservan. No se modificó frontend ni páginas secundarias.

## Variables que debes completar

Obligatorias para contacto: `SMTP_HOST`, `SMTP_PORT`, `SMTP_USERNAME`, `SMTP_PASSWORD`, `SMTP_FROM_EMAIL`, `SMTP_FROM_NAME`, `SMTP_TO_EMAIL`, `RECAPTCHA_SECRET_KEY`.

Preservar para OAuth: `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI`, `GOOGLE_OAUTH_ADMIN_USER`, `GOOGLE_OAUTH_ADMIN_PASSWORD_HASH`, `GOOGLE_OAUTH_TOKEN_FILE`.

Preservar, si están configuradas, para Business Profile: `GOOGLE_BUSINESS_ACCOUNT_ID`, `GOOGLE_BUSINESS_LOCATION_ID`, `GOOGLE_BUSINESS_LOCATION_NAME`, `GOOGLE_BUSINESS_CACHE_FILE`, `GOOGLE_BUSINESS_CACHE_TTL`.

La plantilla `docs/zentdigital-env.example.php` contiene únicamente ejemplos y vacíos. Las entradas no vacías se aplican con `putenv` y prevalecen sobre las variables del proceso; las vacías dejan intacto el entorno existente. No reemplaces una configuración privada existente: añade manualmente las ocho variables de contacto conservando las de Google. Usa el secreto privado de reCAPTCHA asociado a la clave pública actual; no copies la clave pública como secreto.

## Windows local

Para este directorio `C:\Proyectos\zentdigital`, la ubicación exacta es `C:\Proyectos\private\zentdigital-env.php`.

1. Crea `C:\Proyectos\private` fuera del proyecto. Si no existe configuración privada, copia allí `docs\zentdigital-env.example.php` con el nombre `zentdigital-env.php`.
2. Edita esa copia de forma privada y completa los valores manualmente. No introduzcas secretos en comandos de consola, capturas, documentación ni archivos del proyecto.
3. Restringe permisos NTFS al usuario que ejecuta PHP y a los administradores. El document root debe ser `C:\Proyectos\zentdigital`, nunca `C:\Proyectos`.
4. Para Google, usa rutas absolutas externas, por ejemplo `C:/Proyectos/private/google-oauth-token.json` y `C:/Proyectos/private/google-reviews-cache.json`. Conserva archivos reales existentes y sus ubicaciones. PHP necesita lectura de configuración y lectura/escritura del directorio de tokens/caché.
5. Usa PHP 8.1 o superior con cURL y OpenSSL y un almacén CA válido. Si falta confianza TLS, configura `curl.cainfo`/`openssl.cafile` en PHP; no desactives validación.
6. reCAPTCHA sigue siendo obligatorio localmente. Para uso manual, el dominio local debe estar autorizado para esa clave. Las pruebas automatizadas usan sustitutos internos, no un bypass accesible por HTTP.

## Hostinger (preparación manual, sin despliegue realizado)

Si la raíz pública es `/home/USUARIO/domains/DOMINIO/public_html`, el archivo debe ser `/home/USUARIO/domains/DOMINIO/private/zentdigital-env.php`. Si tu raíz difiere, coloca `private` como hermana de la raíz del proyecto: el código deriva la ruta del sistema de archivos, no del dominio ni del directorio de trabajo.

1. Identifica la raíz real del sitio en tu cuenta. Crea `private` en su directorio padre mediante el gestor de archivos o SFTP. No crees `public_html/private`.
2. Si ya existe `zentdigital-env.php`, edítalo conservando las variables Google. Si no existe, sube la plantilla a la ubicación privada y renómbrala. Completa allí los ocho valores SMTP/reCAPTCHA manualmente.
3. Conserva el transporte actual: host de tu servicio SMTP y puerto 587 con STARTTLS. Configura remitente autorizado, usuario y contraseña del buzón y destinatario.
4. Mantén `GOOGLE_REDIRECT_URI` exactamente como `https://www.zentdigital.cl/google/oauth/callback/`. No cambies las credenciales OAuth ni muevas tokens existentes innecesariamente.
5. Configura rutas absolutas privadas para token y caché; verifica acceso por el usuario PHP. Usa directorio 700 y archivos 600 cuando PHP se ejecute con el propietario de la cuenta. Ajusta propietario/grupo si tu hosting utiliza otro usuario; no uses permisos 777.
6. Comprueba que `open_basedir` permite acceder a ese directorio hermano y que PHP tiene cURL/OpenSSL. Si el plan no permite dicho acceso, configura las mismas variables en el entorno del proceso a través del mecanismo admitido por el hosting; no muevas secretos al directorio público.
7. Excluye pruebas, documentación y respaldos del despliegue público. Mantén `display_errors=Off` en producción y logs fuera del directorio público.

No se crearon archivos privados reales, no se copiaron credenciales, no se enviaron correos ni se modificó producción.

## Validación reproducible

Desde la raíz del proyecto:

```powershell
php tests/ContactFormTest.php
php -n tests/RecaptchaTransportTest.php
php tests/ContactMissingConfigTest.php
php tests/GoogleBusinessProfileTest.php
```

- Contacto: 32 comprobaciones correctas, incluyendo métodos/entradas inválidas, ausencia de cada variable, reCAPTCHA rechazado, fallos externos, contrato OK, escape HTML y transporte SMTP/TLS simulado.
- reCAPTCHA: 8 comprobaciones correctas sobre el método real usando funciones cURL falsas con `php -n`: POST/cuerpo, TLS, timeouts y respuestas válidas, malformadas, HTTP fallido y fallo de red.
- Endpoint sin configuración: HTTP 503 y texto genérico comprobados. Esta prueba elimina variables solo del proceso de prueba y requiere que no exista archivo privado externo; aborta si lo encuentra.
- Business Profile: 11 pruebas existentes correctas, sin acceso real a Google.
- Sintaxis: los nueve archivos PHP creados/modificados pasan `php -l`.
- Escaneo de patrones en archivos propios: después del cambio solo aparecen claves públicas de reCAPTCHA y valores ficticios de pruebas. Es una búsqueda heurística, no una garantía de ausencia absoluta de secretos.

## Limitaciones y acciones pendientes

La carpeta proporcionada no tiene metadatos Git reconocibles (`git status` informa que no es un repositorio). No fue posible verificar archivos ya versionados, diferencias contra Git ni secretos históricos. No se hicieron commits, push, reescritura de historial ni despliegues. Cuando esté disponible el repositorio real, verificar el índice y auditar el historial sin imprimir valores; `.gitignore` no elimina secretos ya registrados.

Rota la contraseña SMTP y el secreto de reCAPTCHA retirados: estuvieron en código y podrían permanecer en copias, registros o historial. Durante la lectura inicial, el filtro de ocultación no cubrió el nombre de variable del secreto reCAPTCHA y ese valor apareció en una salida de herramienta; no se reproduce aquí. Considera también esa salida como exposición y sustituye el secreto. Si la rotación exige cambiar la clave pública, coordina ese ajuste fuera de esta fase, que no modifica HTML.

No se certificó entrega real de correo ni conectividad/autorización real de Google, deliberadamente. Antes de desplegar, configura los valores privados; sin ellos contacto responde 503. La protección de permisos/open_basedir del hosting debe verificarse allí. No se avanzó a ajustes visuales.
