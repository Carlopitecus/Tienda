<?php

class Pedido {

    private $idPedido;
    private $cliente;
    private $productos = [];
    private $total;

    public function __construct($idPedido, $cliente){
        $this->idPedido = $idPedido;
        $this->cliente = $cliente;
    }

    public function agregarProducto($producto, $precio){
        $this->productos[] = [
            "producto"=>$producto,
            "precio"=>$precio
        ];
    }

    public function calcularTotal(){

        $this->total = 0;

        foreach($this->productos as $producto){
            $this->total += $producto["precio"];
        }

        return $this->total;
    }

}

?>