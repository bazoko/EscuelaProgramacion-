<?php
class docente extends persona{
private $titulo;
private $especialidad;

public function gettitulo(){
    return $this->titulo;
}
public function settitulo($titulo){
    $this->titulo = $titulo ;
}

public function getespecialidad(){
    return $this ->especialidad;
}    
public function setespecialidad($especialidad){
    $this->especialidad = $especialidad;
}


}
?>