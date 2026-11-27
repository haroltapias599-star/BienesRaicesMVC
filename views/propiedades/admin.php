<main class="contenedor seccion">
    <h1>Administrador de Bienes Raíces</h1>

    <?php
     /** @var int $resultado */
    if($resultado){
        $mensaje = mostrarNotificacion(intval($resultado));
        if($mensaje){
        ?>
        <p class="alerta exito"><?php echo s($mensaje) ?></p>
        <?php
        }
    }
    ?>



    <a href="/propiedades/crear" class="boton boton-verde">Crear Propiedad</a>
    <a href="/vendedores/crear" class="boton boton-amarillo">Crear Vendedor</a>

    <h2>Propiedes</h2>
    <table class="propiedades">
        <thead>
            <tr>
                <th>ID</th>
                <th>Titulo</th>
                <th>Imagen</th>
                <th>Precio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
             <?php  /** @var array $propiedades */
            foreach($propiedades as $propiedad): ?>
            <tr>
                <td><?php echo $propiedad->id; ?></td>
                <td><?php echo $propiedad->titulo; ?></td>
                <td><img  src="/imagenes/<?php echo $propiedad->imagen; ?>" class="imagen-tabla" alt="Venta de Apartamento"></td>
                <td><?php echo $propiedad->precio; ?></td>
                <td>
                    <form method="POST" class="w-100" action="/propiedades/eliminar" >
                        <input type="hidden" name="id" value="<?php echo $propiedad->id; ?>">
                        <input type="hidden" name="tipo" value="propiedad">
                        <input type="submit" class="boton boton-rojo-block" value="eliminar">
                    </form>
                    <a href="/propiedades/actualizar?id=<?php echo $propiedad->id; ?>" class="boton boton-amarillo-block">actualizar</a>
                </td>
            </tr>
            <?php endforeach;?>
        </tbody>
    </table>

    
    <h2>Vendedores</h2>
    <table class="propiedades">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Telefono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody> 
            <?php  /** @var array $vendedores */
            foreach($vendedores as $vendedor): ?>
            <tr>
                <td><?php echo $vendedor->id; ?></td>
                <td><?php echo $vendedor->nombre . " " . $vendedor->apellido; ?></td>
                <td><?php echo $vendedor->telefono; ?></td>
                <td>
                    <form method="POST" class="w-100" action="/vendedores/eliminar" >
                        <input type="hidden" name="id" value="<?php echo $vendedor->id; ?>">
                        <input type="hidden" name="tipo" value="vendedor">
                        <input type="submit" class="boton boton-rojo-block" value="eliminar">
                    </form>
                    <a href="/vendedores/actualizar?id=<?php echo $vendedor->id; ?>" class="boton boton-amarillo-block">actualizar</a>
                </td>
            </tr>
            <?php endforeach;?>
        </tbody>
    </table>

</main>