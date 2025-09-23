<?php
include_once (curso.php);
class estudiante extends persona{
private $matricula;
private $gen;
private $ListaCurso = [];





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

public function calcularpromedi(){
    echo"";
}

public function inscribirse(curso $curso){
    $this->ListaCurso []=$curso;
} 




}
?>