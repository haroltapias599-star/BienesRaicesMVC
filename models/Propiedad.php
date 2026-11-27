<?php

namespace Model;

class Propiedad extends ActiveRecord {
    protected static $tabla = 'propiedades';
    protected static $columnasDB = ['id','titulo','precio','imagen','descripcion','habitaciones','wc','estacionamiento','creado','vendedores_id'];

    public mixed $id;
    public mixed $titulo;
    public mixed $precio;
    public mixed $imagen;
    public mixed $descripcion;
    public mixed $habitaciones;
    public mixed $wc;
    public mixed $estacionamiento;
    public mixed $creado;
    public mixed $vendedores_id;


    public function __construct(array $args = [])
        {
            $this->id = $args['id'] ?? null;
            $this->titulo = $args['titulo'] ?? '';
            $this->precio = $args['precio'] ?? '';
            $this->imagen = $args['imagen'] ?? '';
            $this->descripcion = $args['descripcion'] ?? '';
            $this->habitaciones = $args['habitaciones'] ?? '';
            $this->wc = $args['wc'] ?? '';
            $this->estacionamiento = $args['estacionamiento'] ?? '';
            $this->creado = date('Y/m/d');
            $this->vendedores_id = $args['vendedores_id'] ?? '';
        }

    public function validar(){
         //validar que no se envien los datos vacios
        if(!$this->titulo){
            self::$errores[] = 'Debes agregar un titulo';
        }
        if(strlen($this->titulo) > 45){
            self::$errores[] = 'El titulo no puede exceder los 45 caracteres';
        }
        if(!$this->precio){
            self::$errores[] = 'Debes agregar un precio';
        }
        if(strlen($this->descripcion) <= 50 ){
            self::$errores[] = 'Debes agregar una descripcion mayor a 50 caracteres';
        }
        if(!$this->habitaciones){
            self::$errores[] = 'Debes agregar el numero de habitaciones';
        }
        if(!$this->wc){
            self::$errores[] = 'Debes agregar el numero de baños';
        }
        if(!$this->estacionamiento){
            self::$errores[] = 'Debes agregar el numero de estacionamiento';
        }
        if(!$this->vendedores_id){
            self::$errores[] = 'Seleccione un vendedor';
        }

        //validar la imagen
        if(!$this->imagen){
            self::$errores[] = 'La imagen de la propiedad es obligatoria';
        }
      

        return self::$errores;
    }

    


    
}