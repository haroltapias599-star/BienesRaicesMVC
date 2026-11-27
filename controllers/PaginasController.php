<?php
namespace Controllers;
use MVC\Router;
use Model\Propiedad;
use PHPMailer\PHPMailer\PHPMailer;

class PaginasController {
    public static function index(Router $router) {
        $propiedades = Propiedad::get(3);
        $inicio = true;
        
        $router->render('paginas/index', [
            'propiedades' => $propiedades,
            'inicio' => $inicio
        ]);
    }

    public static function nosotros(Router $router) {
        $router->render('paginas/nosotros', []);
    }


    public static function propiedades(Router $router) {
        $propiedades = Propiedad::all();

        $router->render('paginas/propiedades', [
            'propiedades' => $propiedades
        ]);
    }


    public static function propiedad(Router $router) {

        $id = validarORedireccionar('/propiedades');
        $propiedad = Propiedad::find($id);
        $router->render('paginas/propiedad', [
            'propiedad' => $propiedad
        ]);
    }


    public static function blog(Router $router) {

        $router->render('paginas/blog', []);
    }

    public static function entrada(Router $router) {
        
        $router->render('paginas/entrada', []);
    }


    public static function contacto(Router $router) {

        $mensaje = null;

        if($_SERVER['REQUEST_METHOD'] === 'POST') {

            $respuestas = $_POST;

            //crear una nueva instacia de phpmailer
            $mail = new PHPMailer();

            //configurar SMTP
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Port = 587;
            $mail->Username = '[EMAIL_ADDRESS]';
            $mail->Password = '1234567890';
            $mail->SMTPSecure = 'tls';

            //conigurar el contenido del email
            $mail->setFrom($_POST['email']);
            $mail->addAddress($_POST['email']);
            $mail->Subject = 'Solicitud de Informacion';

            //habilitar html
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';

            //contenido
            $contenido = "<html>";
            $contenido .= "<p>Tienes un nuevo mensaje:</p>";
            $contenido .= "<p><strong>Nombre:</strong> " . $respuestas['nombre'] . "</p>";

            //enviar contenido de manera condicional
            if($respuestas['contacto'] === 'telefono'){
                $contenido .= '<p> Eligio ser contactodo por telefono </p>';
                $contenido .= "<p><strong>Telefono:</strong> " . $respuestas['telefono'] . "</p>";
                $contenido .= "<p><strong>Fecha contacto:</strong> " . $respuestas['fecha'] . "</p>";
                $contenido .= "<p><strong>Hora contacto:</strong> " . $respuestas['hora'] . "</p>";
            } else{
                //es email, entoces agregamos el campo de email
                $contenido .= '<p> Eligio ser contactodo por email </p>';
                $contenido .= "<p><strong>Email:</strong> " . $respuestas['email'] . "</p>";
            }

            $contenido .= "<p><strong>Mensaje:</strong> " . $respuestas['mensaje'] . "</p>";
            $contenido .= "<p><strong>Vende o compra:</strong> " . $respuestas['tipo'] . "</p>";
            $contenido .= "<p><strong>Precio o presupuesto $:</strong> " . $respuestas['precio'] . "</p>";
            $contenido .= "<p><strong>Prefiere ser contactado por:</strong> " . $respuestas['contacto'] . "</p>";
            $contenido .= "</html>";

            $mail->Body = $contenido;


            //enviar email
            if($mail->Send()) {
                $mensaje = "mensaje enviado";
            } else {
                $mensaje = "error al enviar el mensaje";
            }
        }


        $router->render('paginas/contacto', [
            'mensaje' => $mensaje
        ]);
        
    }
}