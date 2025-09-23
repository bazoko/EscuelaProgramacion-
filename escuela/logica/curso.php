<?php
include_once (modulos.php);
class curso{
private $nombre;
private $codigo;
private $cantidad;
private $ListaModulos = [];


public function getnombre(){
    return $this->nombre;
}
public function setnombre($nombre){
    $this->nombre = $nombre ;
}

public function getecodigo(){
    return $this ->codigo;
}    
public function setcodigo($codigo){
    $this->codigo = $codigo;
}
public function getecantidad(){
    return $this ->cantidad;
}    
public function setcantidad($cantidad){
    $this->cantidad = $cantidad;
}

public function AgregarModulos (modulos $modulos){
    $this -> ListaModulos[]=$modulos;
}


}
?>