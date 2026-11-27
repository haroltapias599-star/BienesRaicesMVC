<?php

require 'funciones.php';
require 'config/database.php';
require __DIR__ . '/../vendor/autoload.php';


//conectar a la base de datos

$db = conectarDB();

//clases
use Model\ActiveRecord;

ActiveRecord::setDB($db);
