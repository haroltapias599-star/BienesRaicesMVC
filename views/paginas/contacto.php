<?php 
  /** @var string $mensaje */
?>


<main class="contenedor seccion">
    <h1>Contacto</h1>

    <?php if($mensaje) { ?>
        <p class="alerta exito"><?php echo $mensaje;?></p>
    <?php }?>

    <picture>
        <source srcset="/build/img/destacada3.webp" type="image/webp">
        <source srcset="/build/img/destacada3.jpg" type="image/jpeg">
        <img loading="lazy" src="/build/img/destacada3.jpg" alt="imagen contacto">
    </picture>


    <h2>Llene el formulario de cotacto</h2>

    <form class="formulario">
        <fieldset>
            <legend>Informacion personal</legend>

            <label for="nombre">Nombre</label>
            <input type="text" placeholder="Tu nombre" id="nombre" name="nombre" required>

            <label for="mensaje">Mensaje</label>
            <textarea name="mensaje" id="mensaje" name="mensaje" required></textarea>
        </fieldset>

        <fieldset>
            <legend>Informacion sobre la propiedad</legend>

            <label for="opciones">Vende o Compra</label>
            <select id="opciones" name="contacto[tipo]" required>
                <option value="" disabled selected> ---Seleccione-- </option>
                <option value="Compra">Compra</option>
                <option value="Vende">Vende</option>
            </select>

            <label for="presupuesto">Precio o presupuesto</label>
            <input type="number" placeholder="Tu presupuesto" id="presupuesto" name="contacto[precio]" required>
        </fieldset>


        <fieldset>
            <legend>Contacto</legend>

            <p>Como desea ser contactodo</p>
            <div class="forma-contacto">
                <label for="contactar-telefono">Telefono</label>
                <input name="contacto[contacto]" type="radio" value="telefono" id="contactar-telefono" required>

                <label for="contactar-email">Email</label>
                <input name="contacto[contacto]" type="radio" value="email" id="contactar-email" required>
            </div>

            <div id="contacto"> </div>
           
        </fieldset>

        <input type="submit" value="Enviar" class="boton-verde">
    </form>
</main>