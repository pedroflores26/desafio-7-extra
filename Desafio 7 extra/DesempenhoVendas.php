<?php

class DesempenhoVendas {
    private $nome;
    private $salarioBase;
    private $totalVendas;

    // Construtor
    public function __construct($nome, $salarioBase, $totalVendas) {
        $this->nome = $nome;
        $this->salarioBase = $salarioBase;
        $this->totalVendas = $totalVendas;
    }

    // Calcula comissão (5%)
    public function calcularComissao() {
        return $this->totalVendas * 0.05;
    }

    // Verifica se bateu meta
    public function verificarMeta($meta) {
        if ($this->totalVendas > $meta) {
            return 500; // bônus fixo
        }
        return 0;
    }

    // Calcula salário final
    public function getSalarioFinal($meta) {
        $comissao = $this->calcularComissao();
        $bonus = $this->verificarMeta($meta);

        return $this->salarioBase + $comissao + $bonus;
    }

    // Exibe contra-cheque
    public function exibirContraCheque($meta) {
        $comissao = $this->calcularComissao();
        $bonus = $this->verificarMeta($meta);
        $salarioFinal = $this->getSalarioFinal($meta);

        echo "<h2>Contra-Cheque</h2>";
        echo "Vendedor: {$this->nome}<br>";
        echo "Total de Vendas: R$ " . number_format($this->totalVendas, 2, ',', '.') . "<br>";
        echo "Salário Base: R$ " . number_format($this->salarioBase, 2, ',', '.') . "<br>";
        echo "Comissão (5%): R$ " . number_format($comissao, 2, ',', '.') . "<br>";
        echo "Bônus: R$ " . number_format($bonus, 2, ',', '.') . "<br>";
        echo "<strong>Salário Final: R$ " . number_format($salarioFinal, 2, ',', '.') . "</strong>";
    }
}

// ================= TESTE =================

$vendedor = new DesempenhoVendas("Pedro", 2000, 15000);

// meta de vendas
$meta = 10000;

$vendedor->exibirContraCheque($meta);

?>