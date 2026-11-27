<main class="contenedor seccion">
    <h1>Crear Vendedor</h1>

    <a href="/admin" class="boton boton-verde">Volver</a>

    <!--mostrar errores-->
   
    <?php
    /** @var array $errores */
    foreach($errores as $error): ?>
        <div class="alerta error">
            <?php echo $error; ?>
        </div>
    <?php endforeach; ?>

    <form action="/vendedores/crear" method="POST" class="formulario" enctype="multipart/form-data">
        <?php include 'formulario.php'; ?>

        <!-- Informacion general -->

          <input type="submit" value="Crear Vendedor" class="boton boton-verde">


    </form>
</main>