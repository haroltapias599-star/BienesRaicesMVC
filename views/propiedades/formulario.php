
<?php
/** @var \App\Propiedad $propiedad */
/** @var \mysqli_result $resultado */
/** @var \App\Vendedor[] $vendedores */
?>
        
        <fieldset>
            <legend>Información General</legend>
                <label for="titulo">Titulo</label>
                <input name="propiedad[titulo]" type="text" id="titulo" placeholder="Titulo de la propiedad" maxlength="45" value="<?php echo s($propiedad->titulo); ?>">

                <label for="precio">Precio</label>
                <input name="propiedad[precio]" type="number" id="precio" placeholder="Precio de la propiedad" value="<?php echo s($propiedad->precio); ?>">

                <label for="imagen">Imagen</label>
                <input  type="file" id="imagen" name="propiedad[imagen]" accept="image/jpeg, image/png">
                <?php if($propiedad->imagen): ?>
                   <img src="/imagenes/<?php echo $propiedad->imagen; ?>" class="imagen-small">
                <?php endif; ?>
                
                <label for="descripcion">Descripción</label>
                <textarea  name="propiedad[descripcion]" id="descripcion" placeholder="Descripción de la propiedad"><?php echo s($propiedad->descripcion); ?></textarea>
        </fieldset>

        <!-- informacion de la propiedad-->

        <fieldset>
            <legend>Informacion de la propiedad</legend>

            <label for="habitaciones">Habitaciones</label>
            <input name="propiedad[habitaciones]" type="number" id="habitaciones" placeholder="Ej: 3" min="1" max="10" value="<?php echo s($propiedad->habitaciones); ?>">

            <label for="wc">Baños</label>
            <input name="propiedad[wc]" type="number" id="wc" placeholder="Ej: 2" min="1" max="10" value="<?php echo s($propiedad->wc); ?>">

            <label for="estacionamiento">Estacionamiento</label>
            <input name="propiedad[estacionamiento]" type="number" id="estacionamiento" placeholder="Ej: 2" min="1" max="10" value="<?php echo s($propiedad->estacionamiento); ?>">
        </fieldset>

        <!-- informacion del vendedor-->

        <fieldset>
            <legend>Vendedor</legend>
            <label for="vendedor">Vendedor</label>
            <select name="propiedad[vendedores_id]" id="vendedor">
                <option selected value="">--Seleccione--</option>
                <?php foreach($vendedores as $vendedor): ?>
                    <option 
                        <?php echo $propiedad->vendedores_id === $vendedor->id ? 'selected' : ''; ?>
                        value="<?php echo s($vendedor->id); ?>"
                    ><?php echo s($vendedor->nombre) . " " . s($vendedor->apellido); ?></option>
                <?php endforeach; ?>
            </select>    
        </fieldset> 
