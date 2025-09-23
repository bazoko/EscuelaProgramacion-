<?php
include_once (evaluaciones.php);
class modulos{
private $unidad;
private $nombre;
private $descripcion;
private $ListaEvaluaciones;

public function getnombre(){
    return $this->nombre;
}
public function setnombre($nombre){
    $this->nombre = $nombre ;
}

public function geteunidad(){
    return $this ->unidad;
}    
public function setunidad($unidad){
    $this->unidad = $unidad;
}
public function getdescripcion(){
    return $this ->descripcion;
}    
public function setdescripcion($descripcion){
    $this->descripcion = $descripcion;
}

public function AgregarEvaluaciones (evaluaciones $evaluaciones){
    $this-> ListaEvaluaciones[]=$evaluaciones;
}

}
?>