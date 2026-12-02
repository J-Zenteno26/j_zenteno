<?php
$pageKind = 'legal';
$pageTitle = "Uso de Datos de Google | ZentDigital";
$pageDescription = "Información sobre cómo ZentDigital utiliza Google OAuth y Google Business Profile APIs para acceder y mostrar información de su propio Perfil de Negocio.";
$canonical = "https://zentdigital.cl/uso-datos-google/";
require __DIR__."/../sections/editorial/document-start.php";
require __DIR__."/../sections/editorial/header.php";
?>
<main id="main" class="legal-main">
    <section class="legal-hero"><div class="shell"><div class="legal-hero-inner">
      <span class="legal-kicker">Legal · Integraciones</span><h1>Uso de Datos de Google</h1>
      <p class="legal-intro">Cómo ZentDigital utiliza información obtenida mediante Google OAuth y Google Business Profile APIs.</p>
      <div class="legal-meta"><span>Última actualización · 27 octubre 2026</span></div>
    </div></div></section>

    <div class="shell legal-layout">
      <aside class="legal-toc" aria-label="Índice de contenidos"><strong>Índice</strong><nav>
        <a href="#servicios">01 · Servicios</a><a href="#finalidad">02 · Finalidad</a><a href="#utilizacion">03 · Utilización</a><a href="#almacenamiento">04 · Almacenamiento</a><a href="#comparticion">05 · Compartición</a><a href="#limited-use">06 · Limited Use</a><a href="#revocacion">07 · Revocación</a><a href="#eliminacion">08 · Eliminación</a><a href="#seguridad">09 · Seguridad</a><a href="#resenas">10 · Reseñas</a><a href="#relacion">11 · Relación con Google</a><a href="#contacto">12 · Contacto</a>
      </nav></aside>

      <article class="legal-content">
        <p>Esta página explica específicamente cómo <strong>ZentDigital</strong> utiliza información obtenida mediante servicios y APIs de Google.</p>
        <p>Complementa la Política de Privacidad general de ZentDigital.</p>

        <section id="servicios" class="legal-section"><h2><span>01</span>Servicios de Google utilizados</h2>
          <p>ZentDigital puede utilizar <strong>Google Business Profile APIs</strong> y <strong>Google OAuth 2.0</strong> para acceder de forma autorizada a información perteneciente al Perfil de Negocio de ZentDigital.</p>
          <p>La integración se realiza utilizando permisos oficiales proporcionados por Google.</p>
        </section>

        <section id="finalidad" class="legal-section"><h2><span>02</span>Finalidad del acceso</h2>
          <p>El acceso tiene como finalidad permitir que ZentDigital consulte y muestre automáticamente en su propio sitio web información relacionada con su Perfil de Negocio.</p><p>En particular, la integración puede utilizarse para consultar:</p>
          <ul><li>información identificativa de la ficha;</li><li>calificación promedio;</li><li>número total de opiniones;</li><li>reseñas publicadas;</li><li>puntuación de una reseña;</li><li>comentario público;</li><li>nombre público del autor;</li><li>fecha de publicación;</li><li>respuestas públicas asociadas a las reseñas.</li></ul>
          <p>La integración no tiene como finalidad acceder a información ajena a la administración del Perfil de Negocio de ZentDigital.</p>
        </section>

        <section id="utilizacion" class="legal-section"><h2><span>03</span>Cómo se utilizan los datos</h2>
          <p>La información obtenida desde Google se utiliza exclusivamente para:</p>
          <ul><li>presentar opiniones y calificaciones de ZentDigital en www.zentdigital.cl;</li><li>mantener esa información actualizada;</li><li>reducir la necesidad de copiar manualmente las reseñas;</li><li>administrar técnicamente la integración entre ZentDigital y Google Business Profile.</li></ul>
          <div class="legal-callout"><p>Los datos obtenidos mediante Google no se utilizan para publicidad personalizada, elaboración de perfiles, venta de datos, prospección comercial de terceros ni entrenamiento de modelos.</p></div>
        </section>

        <section id="almacenamiento" class="legal-section"><h2><span>04</span>Almacenamiento</h2>
          <p>ZentDigital podrá almacenar temporalmente una copia técnica o caché de la información obtenida desde Google para evitar solicitudes innecesarias a la API y mejorar el rendimiento del sitio.</p>
          <p>Esta copia no cambia ni modifica la información existente en Google.</p>
          <p>Las credenciales OAuth, tokens de acceso y secretos asociados a la integración deberán mantenerse en el servidor y no exponerse públicamente en el código del navegador.</p>
        </section>

        <section id="comparticion" class="legal-section"><h2><span>05</span>Compartición de información</h2>
          <p>ZentDigital no vende ni comercializa información obtenida mediante las APIs de Google.</p>
          <p>La información no será compartida con terceros salvo cuando sea estrictamente necesario para operar la infraestructura técnica del servicio o cuando exista una obligación legal.</p>
        </section>

        <section id="limited-use" class="legal-section"><h2><span>06</span>Google API Services User Data Policy</h2>
          <div class="legal-callout"><p>El uso y transferencia a cualquier otra aplicación de información recibida desde las APIs de Google se realizará de conformidad con la <strong>Google API Services User Data Policy</strong>, incluidos los requisitos de <strong>Limited Use</strong>.</p></div>
          <p>ZentDigital solicita únicamente los permisos necesarios para implementar las funciones descritas en esta política.</p>
        </section>

        <section id="revocacion" class="legal-section"><h2><span>07</span>Revocación del acceso</h2>
          <p>La persona titular de la cuenta Google utilizada para autorizar la integración puede revocar el acceso concedido a ZentDigital desde la configuración de seguridad de su cuenta Google.</p>
          <p>Después de la revocación, ZentDigital dejará de poder realizar nuevas consultas que requieran dicha autorización.</p>
          <p>La eliminación de información almacenada temporalmente por ZentDigital no elimina ni modifica las reseñas originales almacenadas por Google.</p>
        </section>

        <section id="eliminacion" class="legal-section"><h2><span>08</span>Eliminación de datos</h2>
          <p>Cuando una autorización sea revocada o la integración deje de utilizarse, ZentDigital podrá eliminar los tokens, credenciales asociadas y datos almacenados que ya no sean necesarios para prestar el servicio.</p>
          <p>También podrá solicitarse la eliminación de datos almacenados por ZentDigital escribiendo a:</p><p><span class="legal-placeholder">contacto@zentdigital.cl</span></p>
        </section>

        <section id="seguridad" class="legal-section"><h2><span>09</span>Seguridad</h2>
          <p>ZentDigital adopta medidas razonables para limitar el acceso a credenciales, tokens y datos obtenidos mediante APIs externas.</p>
          <p>Las credenciales privadas no deben publicarse en repositorios públicos, código JavaScript accesible desde el navegador ni archivos disponibles públicamente.</p>
        </section>

        <section id="resenas" class="legal-section"><h2><span>10</span>Información pública de reseñas</h2>
          <p>Las reseñas que puedan mostrarse en ZentDigital corresponden a información publicada en el Perfil de Negocio de ZentDigital.</p>
          <p>Cuando corresponda, se respetarán las atribuciones, nombres públicos y demás requisitos establecidos por Google para la presentación de estos contenidos.</p>
        </section>

        <section id="relacion" class="legal-section"><h2><span>11</span>Relación con Google</h2>
          <p>ZentDigital utiliza servicios proporcionados por Google, pero no forma parte de Google ni actúa en representación de Google.</p>
          <p>El uso de servicios de Google está además sujeto a las políticas y condiciones correspondientes de Google.</p>
          <div class="legal-related"><a href="/privacidad/">Ver Política de Privacidad </a><a href="/terminos/">Ver Términos de Uso </a></div>
        </section>

        <section id="contacto" class="legal-section"><h2><span>12</span>Contacto</h2>
          <p>Para consultas relacionadas específicamente con el acceso o uso de datos provenientes de Google:</p><p><strong>ZentDigital</strong><br>www.zentdigital.cl</p><p><span class="legal-placeholder">contacto@zentdigital.cl</span></p>
        </section>
      </article>
    </div>
  </main>
<?php require __DIR__."/../sections/editorial/footer.php"; ?>
</body></html>
