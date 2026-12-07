<?php 
// creamos una clase llamada Canciones, que nos servira para simular la base de datos
class Canciones{
/*creamos la clase Canciones y dentro de ella un metodo 
que nos devuelva un arreglo con canciones, artista y duracion*/
    public function mostrarCanciones(){
        // arreglo de canciones con su respectivo artista y duracion
        return[ 
        ["titulo" => "Bohemian Rhapsody", "artista"=> "Queen", "duracion" =>"5,55"],
        ["titulo" => "Stairway to Heaven", "artista"=> "Led Zeppelin", "duracion" =>"8,55"],
        ["titulo" => "Hotel California", "artista"=> "Eagles", "duracion" =>"6,30"],
        ["titulo" => "Imagine", "artista"=> "John Lennon", "duracion" =>"3,05"],
    ];

    }

}
?>