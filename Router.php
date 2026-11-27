<?php

namespace MVC;

class Router {

    public array $rutasGET = [];
    public array $rutasPOST = [];

    public function get(string $url, $fn) {
        $this->rutasGET[$url] = $fn;
    }

    public function post(string $url, $fn) {
        $this->rutasPOST[$url] = $fn;
    }
    
    //comprueba las rutas
    public function comprobarRutas() {

        session_start();

        $auth = $_SESSION['login'] ?? null;

        //arreglo de rutas de url
        $rutas_protegidas = ['/admin', '/propiedades/crear', '/propiedades/actualizar', '/propiedades/eliminar', '/vendedores/crear', '/vendedores/actualizar', '/vendedores/eliminar'];

        $urlActual = $_SERVER['PATH_INFO'] ?? '/';
        $metodo = $_SERVER['REQUEST_METHOD'];

        if($metodo === 'GET') {
            $fn = $this->rutasGET[$urlActual] ?? null;
        } else {
            $fn = $this->rutasPOST[$urlActual] ?? null;
        }

        //proteger las rutas
        if(in_array($urlActual, $rutas_protegidas) && !$auth){
            header('Location: /');
        }

        //para encontrar la funcion
        if($fn){
            call_user_func($fn, $this);
        } else {
            echo "Pagina no encontrada";
        }
    }


    //muestra una vista
    public function render(string $view, array $datos = []) {

        foreach($datos as $key => $value) {
            $$key = $value;
        }

        ob_start();
        include __DIR__ . "/views/{$view}.php";

        $contenido = ob_get_clean();
        include __DIR__ . "/views/layout.php";
    }
}