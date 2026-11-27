<?php 
namespace Controllers;

use MVC\Router;
use Model\Vendedor;

class VendedorController {
    public static function crear(Router $router) {

        $errores = Vendedor::getErrores();
        $vendedor = new Vendedor;


        //Ejecutar el código después de que el usuario envía el formulario.
        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            $vendedor = new Vendedor($_POST['vendedor']);
            //Validar que el vendedor no tenga datos vacíos
            $errores = $vendedor->validar();

            //Muestra alertas si hay errores
            if(empty($errores)){
                $vendedor->guardar();
            }

        }

     
        $router->render('/vendedores/crear', [
            'errores' => $errores,
            'vendedor' => $vendedor
        ]);
        
    }

    public static function actualizar(Router $router) {
        $errores = Vendedor::getErrores();
        $id = validarORedireccionar('/admin');
        $vendedor = Vendedor::find($id);

        //Ejecutar el código después de que el usuario envía el formulario.
        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            $args = $_POST['vendedor'];
            $vendedor->sincronizar($args);
            //Validar que el vendedor no tenga datos vacíos
            $errores = $vendedor->validar();

            //Muestra alertas si hay errores
            if(empty($errores)){
                $vendedor->guardar();
            }

        }

        $router->render('/vendedores/actualizar', [
            'errores' => $errores,
            'vendedor' => $vendedor
        ]);
    }

    public static function eliminar() {

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            //validar el id
            $id = $_POST['id'];
            $id = filter_var($id, FILTER_VALIDATE_INT);

            //valida que sea un id válido
            if($id){
                    $tipo = $_POST['tipo'];

                    if(validarTipoContenido($tipo)){
                        $vendedor = Vendedor::find($id);
                        $vendedor->eliminar();
                    }
                
            }

        }
        
    }
}