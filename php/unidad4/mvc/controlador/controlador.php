<?php
// incluimos el archivo Canciones.php para poder usar la clase Canciones
require_once("../modelo/Canciones.php");

class CancionesController{

    // creamos un metodo llamado index que nos servira para mostrar las canciones
    public function index(){
        // creamos una instancia de la clase Canciones
        $model = new Canciones();
        // llamamos al metodo mostrarCanciones y guardamos el resultado en una variable
        $canciones = $model->mostrarCanciones();

        // incluimos la vista para mostrar las canciones
        require_once("../vista/vista.php");
    }

    public function crearCanción($titulo, $artista, $duracion){
        //creamos la validación para que no se puedan crear canciones con campos vacíos
    if(empty($titulo) or empty($artista) or(empty($duracion))){
        echo"Error: no se pueden crear canciones con campos vacios";

        }else {
        echo "Canción creada con exito : $titulo - $artista - $duracion";
        }

    }
}

?>
