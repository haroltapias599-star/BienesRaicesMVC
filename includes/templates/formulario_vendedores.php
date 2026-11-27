
<?php
/** @var \App\Vendedor $vendedor */
/** @var \mysqli_result $resultado */
/** @var \App\Vendedor[] $vendedores */
?>
  
<fieldset>
    <legend>Información General</legend>
        <label for="nombre">Nombre</label>
            <input name="vendedor[nombre]" type="text" id="nombre" placeholder="Nombre del vendedor" value="<?php echo s($vendedor->nombre); ?>">

        <label for="apellido">Apellido</label>
        <input name="vendedor[apellido]" type="text" id="apellido" placeholder="Apellido del vendedor" value="<?php echo s($vendedor->apellido); ?>">
</fieldset>

<fieldset>
    <legend>Información de Contacto</legend>
    <label for="telefono">Telefono</label>
    <input name="vendedor[telefono]" type="text" id="telefono" placeholder="Telefono del vendedor" value="<?php echo s($vendedor->telefono); ?>">
</fieldset>
