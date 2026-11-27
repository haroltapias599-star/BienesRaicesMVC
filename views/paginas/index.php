<!--Main-->

<main class="contenedor seccion">
    <H1>Mas sobre nosotros</H1>

    <?php include 'iconos.php'; ?>
</main>


<!--Section-->
<section class="seccion contenedor">
    <h2>Casas y Departamentos en ventas</h2>

    <?php 
        include 'listado.php'; 
    ?>

    <div class="alinear-derecha">
        <a class="boton-verde" href="/propiedades">Ver todas</a>
    </div>
</section>

<!--contacto-->
<section class="imagen-contacto">
    <h2>Ecuentra la casa de tus sueños</h2>
    <p>LLena el formulario de contacto y un asesor se pondra en contacto contigo</p>
    <a class="boton-amarillo" href="/contacto">Contactános</a>
</section>


<!--Nuestro block-->
<div class="contenedor seccion seccion-inferior">
    <section class="blog">
        <h3>Nuestro blog</h3>

        <!--Primera entrada-->
        <article class="entrada-blog">
            <div class="imagen">
                <picture>
                    <source srcset="/build/img/blog1.webp" type="image/webp">
                    <source srcset="/build/img/blog1.jpg" type="image/jpeg">
                    <img loading="lazy" src="/build/img/blog1.jpg" alt="Texto blog">
                </picture>
            </div>

            <div class="texto-entrada">
                <a href="/entrada">
                    <h4>Terraza en el techo de casa</h4>
                </a>

                <p>Escrito el <span>20/10/2026</span> por: <span>Admin</span></p>

                <p>
                    consejos para construir una terraza en el techo de tu casa con los mejores materiales
                </p>

            </div>
        </article>

        <!--Segunda entrada-->
        <article class="entrada-blog">
            <div class="imagen">
                <picture>
                    <source srcset="/build/img/blog2.webp" type="image/webp">
                    <source srcset="/build/img/blog2.jpg" type="image/jpeg">
                    <img loading="lazy" src="/build/img/blog2.jpg" alt="Texto blog">
                </picture>
            </div>

            <div class="texto-entrada">
                <a href="/entrada">
                    <h4>Guia para decoracion de tu hogar</h4>
                </a>

                <p>Escrito el <span>20/10/2026</span> por: <span>Admin</span></p>

                <p>
                    Maximixa el espacio en tu hogar con esta guia, aprende a cambiar muebles y colores para darle vida a tu espacio
                </p>

            </div>
        </article>
    </section>

    <!--Seccion dos-->
    <section class="testimoniales">
        <h3>Testimoniales</h3>

        <div class="testimonial">
            <blockquote>
                El personal se comporto de una excelente manera,
                buena atencion y la casa que me ofrecieron cunple
                con todas las espectativas
            </blockquote>
            <p>- Usuario</p>

        </div>
    </section>

</div>