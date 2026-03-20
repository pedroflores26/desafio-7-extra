<?php

class MonitorEnergia {
    private $leituraAnterior;
    private $leituraAtual;
    private $bandeira;

    // Construtor
    public function __construct($anterior, $atual, $bandeira) {
        $this->leituraAnterior = $anterior;
        $this->leituraAtual = $atual;
        $this->bandeira = $bandeira;
    }

    // Calcula consumo
    public function calcularConsumo() {
        return $this->leituraAtual - $this->leituraAnterior;
    }

    // Define tarifa com base na bandeira
    public function definirTarifa() {
        switch ($this->bandeira) {
            case "Verde":
                return 0.50;
            case "Amarela":
                return 0.65;
            case "Vermelha":
                return 0.80;
            default:
                return 0;
        }
    }

    // Calcula valor total
    public function calcularValorTotal() {
        $consumo = $this->calcularConsumo();
        $tarifa = $this->definirTarifa();

        return $consumo * $tarifa;
    }

    // Exibe fatura
    public function exibirFatura() {
        $consumo = $this->calcularConsumo();
        $tarifa = $this->definirTarifa();
        $total = $this->calcularValorTotal();

        echo "<h2>Fatura de Energia</h2>";
        echo "Leitura Anterior: {$this->leituraAnterior} KWh<br>";
        echo "Leitura Atual: {$this->leituraAtual} KWh<br>";
        echo "Consumo: {$consumo} KWh<br>";
        echo "Bandeira: {$this->bandeira}<br>";
        echo "Tarifa: R$ " . number_format($tarifa, 2, ',', '.') . " por KWh<br>";
        echo "<strong>Total a pagar: R$ " . number_format($total, 2, ',', '.') . "</strong>";
    }
}

// ================= TESTE =================

$energia = new MonitorEnergia(1000, 1200, "Vermelha");

$energia->exibirFatura();

?>