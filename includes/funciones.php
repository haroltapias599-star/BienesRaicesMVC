<?php

define('TEMPLATES_URL', __DIR__ . '/templates');
define('FUNCIONES_URL', __DIR__ . '/funciones.php');
define('CARPETA_IMAGENES', $_SERVER['DOCUMENT_ROOT'] . '/imagenes/');



function incluirTemplate(string $nombre, bool $inicio = false)
{
    include TEMPLATES_URL . "/{$nombre}.php";
}

function estaAutenticado(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (empty($_SESSION['login'])) {
        header("Location: /");
        exit;
    }
}

//funcio debuguear
function debuguear(mixed $variable){
    echo "<pre>";
    var_dump($variable);
    echo "</pre>";
    exit;
}


//funcion para sanear el html
function s(mixed $html): string {
    $s = htmlspecialchars($html);
    return $s;
}

//validar tipo de contenido
function validarTipoContenido(string $tipo) {
    $tipos = ['vendedor', 'propiedad'];
    return in_array($tipo, $tipos);
}

//muestra los mensajes de error
function mostrarNotificacion(string $codigo){
    $mensaje = '';

    switch($codigo) {
        case '1':
            $mensaje = "Creado correctamente";
            break;
        case '2':
            $mensaje = "Actualizado correctamente";
            break;
        case '3':
            $mensaje = "Eliminado correctamente";
            break;
        default:
            $mensaje = false;
            break;
    }

    return $mensaje;

}

//funcion para validar o redirecionar
function validarORedireccionar(string $url){
    $id = $_GET['id'];
    $id = filter_var($id, FILTER_VALIDATE_INT);


    if(!$id){
        header("Location: {$url}");
    }

    return $id;

}
