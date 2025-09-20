<?php
class estudiante extends persona{
private $matricula;
private $gen;

public function getmatricula(){
    return $this->matricula;
}
public function settitulo($matricula){
    $this->matricula = $matricula ;
}

public function getegen(){
    return $this ->gen;
}    
public function setgen($gen){
    $this->gen = $gen;
}



}
?>