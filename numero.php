<?php
// Tipo De Dados Escalares

$inteiro = 42;
$decimal = 3.14;
$texto = "O Palmeiras e o melhor time";
$boleano = true;

echo "tipo inteiro";
var_dump ($inteiro);

echo "tipo float:";
var_dump ($decimal);

echo "tipo string:";
var_dump ($texto);

echo "tipo bolean:";
var_dump ($boleano);

//Tipos composto

$arrayNumerico = [10, 20, 30];
$arrayAssociativo = [
    
    "nome" => "Carlos",
    "idade" => 35,
    "casado" => true
];

echo "Array Numerico:";
var_dump ($arrayNumerico);

echo "Array Associativo:";
var_dump ($arrayAssociativo);

//Objeto ( Classe + instancia)
class Pessoa {
    public $nome;
    public $idade;

    public function apresentar(){
        return "olá, eu sou {$this->nome},
        tenho {$this->idade} anos.";
    }   

   
}
$pessoa = new Pessoa();
$pessoa->nome = "Ana";
$pessoa->idade = 25;
  
echo "objeto Pessoa:";
var_dump($pessoa);
echo $pessoa->apresentar();

?>