<?php
include_once (notas.php);
class evaluacion{
private $titulo;
private $fecha;
private $puntaje;
private $tipo;
private $notas;
private $docente;


public function AgregarDocente (docente $docente){
    $this-> AgregarDocente = $docente;
}

public function AgregarNotas (notas $notas){
    $this-> AgregarNotas = $notas;
}

public function getitulo(){
    return $this->titulo;
}
public function settitulo($titulo){
    $this->titulo = $titulo ;
}

public function getfecha(){
    return $this ->fecha;
}    
public function setfecha($fecha){
    $this->fecha = $fecha;
}
public function getpuntaje(){
    return $this ->puntaje;
}    
public function setpuntaje($puntaje){
    $this->puntaje = $puntaje;
}
public function gettipo(){
    return $this ->tipo;
}    
public function settipo($tipo){
    $this->tipo = $tipo;
}
}
?>