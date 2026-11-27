<?php
namespace Model;

class Vendedor extends ActiveRecord {
    protected static $tabla = 'vendedores';
    protected static $columnasDB = ['id','nombre','apellido','telefono'];

    public mixed $id;
    public mixed $nombre;
    public mixed $apellido;
    public mixed $telefono;

    public function __construct(array $args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->nombre = $args['nombre'] ?? '';
        $this->apellido = $args['apellido'] ?? '';
        $this->telefono = $args['telefono'] ?? '';
    }

    public function validar()
    {
        if(!$this->nombre){
            self::$errores[] = "El nombre es obligatorio";
        }
        if(!$this->apellido){
            self::$errores[] = "El apellido es obligatorio";
        }
        if(!$this->telefono){
            self::$errores[] = "El telefono es obligatorio";
        }

        if(!preg_match('/[0-9]{10}/', $this->telefono)){
            self::$errores[] = "El telefono debe ser numerico y tener 10 digitos";
        }

        return self::$errores;
    }
}
