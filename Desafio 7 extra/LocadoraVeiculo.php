<?php

class LocadoraVeiculo {
    private $modelo;
    private $valorDiaria;
    private $kmInicial;
    private $kmFinal;
    private $dias;

    // Construtor
    public function __construct($modelo, $valorDiaria, $kmInicial, $kmFinal) {
        $this->modelo = $modelo;
        $this->valorDiaria = $valorDiaria;
        $this->kmInicial = $kmInicial;
        $this->kmFinal = $kmFinal;
    }

    // Calcula valor base (diárias)
    public function calcularDias($quantidade) {
        $this->dias = $quantidade;
        return $quantidade * $this->valorDiaria;
    }

    // Calcula KM rodado
    public function calcularKmRodado() {
        return $this->kmFinal - $this->kmInicial;
    }

    // Calcula custo extra por KM excedente
    public function calcularCustoExtra($limiteGratis, $valorPorKm) {
        $kmRodado = $this->calcularKmRodado();

        if ($kmRodado > $limiteGratis) {
            $excedente = $kmRodado - $limiteGratis;
            return $excedente * $valorPorKm;
        }

        return 0;
    }

    // Gera fatura completa
    public function gerarFatura($limiteGratis, $valorPorKm) {
        $valorBase = $this->calcularDias($this->dias);
        $kmRodado = $this->calcularKmRodado();
        $extra = $this->calcularCustoExtra($limiteGratis, $valorPorKm);
        $total = $valorBase + $extra;

        echo "<h2>Fatura de Locação</h2>";
        echo "Modelo: {$this->modelo}<br>";
        echo "Dias: {$this->dias}<br>";
        echo "KM rodado: {$kmRodado} km<br>";
        echo "Valor base: R$ " . number_format($valorBase, 2, ',', '.') . "<br>";
        echo "Custo extra: R$ " . number_format($extra, 2, ',', '.') . "<br>";
        echo "<strong>Total: R$ " . number_format($total, 2, ',', '.') . "</strong>";
    }
}

// ================== TESTE ==================

$carro = new LocadoraVeiculo("Onix", 100, 1000, 1200);

// Define dias alugados
$carro->calcularDias(3);

// Gera fatura (limite grátis = 100km, valor por km = 2 reais)
$carro->gerarFatura(100, 2);

?>