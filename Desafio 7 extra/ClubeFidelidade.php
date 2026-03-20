<?php

class ClubeFidelidade {
    private $nomeCliente;
    private $saldoPontos;
    private $valorCompra;

    // Construtor
    public function __construct($nomeCliente, $saldoInicial, $valorCompra) {
        $this->nomeCliente = $nomeCliente;
        $this->saldoPontos = $saldoInicial;
        $this->valorCompra = $valorCompra;
    }

    // Converte compra em pontos (R$10 = 1 ponto)
    public function converterParaPontos() {
        $pontos = floor($this->valorCompra / 10);
        $this->saldoPontos += $pontos;
        return $pontos;
    }

    // Verifica se pode resgatar
    public function verificarResgate($custoBrinde) {
        if ($this->saldoPontos >= $custoBrinde) {
            return "Resgate Autorizado";
        } else {
            return "Pontos Insuficientes";
        }
    }

    // Aplica resgate
    public function aplicarResgate($custoBrinde) {
        if ($this->saldoPontos >= $custoBrinde) {
            $this->saldoPontos -= $custoBrinde;
            return "Brinde resgatado com sucesso!";
        } else {
            return "Não foi possível resgatar.";
        }
    }

    // Extrato
    public function extrato() {
        $valorEmReais = $this->saldoPontos * 0.5;

        echo "<h2>Extrato de Pontos</h2>";
        echo "Cliente: {$this->nomeCliente}<br>";
        echo "Saldo de Pontos: {$this->saldoPontos} pts<br>";
        echo "Equivalente em desconto: R$ " . number_format($valorEmReais, 2, ',', '.') . "<br>";
    }
}

// ================= TESTE =================

$cliente = new ClubeFidelidade("Pedro", 10, 120);

// Converter compra em pontos
$pontosGanhos = $cliente->converterParaPontos();
echo "Pontos ganhos: {$pontosGanhos}<br><hr>";

// Verificar resgate
echo $cliente->verificarResgate(15) . "<br>";

// Aplicar resgate
echo $cliente->aplicarResgate(15) . "<br><hr>";

// Mostrar extrato
$cliente->extrato();

?>