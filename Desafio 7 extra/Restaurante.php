<?php

class PedidoRestaurante {
    private $consumo;
    private $couvert = 0;
    private $pessoas;

    // Construtor
    public function __construct($consumo, $pessoas) {
        $this->consumo = $consumo;
        $this->pessoas = $pessoas;
    }

    // Adiciona couvert artístico
    public function adicionarCouvert($valor) {
        $this->couvert += $valor;
    }

    // Calcula taxa de serviço (10% sobre consumo SEM couvert)
    public function calcularTaxaServico() {
        return $this->consumo * 0.10;
    }

    // Total com taxas
    public function totalComTaxas() {
        return $this->consumo + $this->calcularTaxaServico() + $this->couvert;
    }

    // Divide a conta
    public function dividirConta() {
        return $this->totalComTaxas() / $this->pessoas;
    }

    // Exibe conta completa
    public function exibirConta() {
        $taxa = $this->calcularTaxaServico();
        $total = $this->totalComTaxas();
        $porPessoa = $this->dividirConta();

        echo "<h2>Conta do Restaurante</h2>";
        echo "Consumo: R$ " . number_format($this->consumo, 2, ',', '.') . "<br>";
        echo "Couvert: R$ " . number_format($this->couvert, 2, ',', '.') . "<br>";
        echo "Taxa de Serviço (10%): R$ " . number_format($taxa, 2, ',', '.') . "<br>";
        echo "Pessoas: {$this->pessoas}<br>";
        echo "<strong>Total: R$ " . number_format($total, 2, ',', '.') . "</strong><br>";
        echo "<strong>Por pessoa: R$ " . number_format($porPessoa, 2, ',', '.') . "</strong>";
    }
}

// ================= TESTE =================

$pedido = new PedidoRestaurante(200, 4);

// adicionando couvert
$pedido->adicionarCouvert(20);

$pedido->exibirConta();

?>