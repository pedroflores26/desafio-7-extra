<?php

class SistemaLogin {
    private $usuarioCadastrado;
    private $senhaCadastrada;
    private $tentativas = 0;

    // Construtor
    public function __construct($usuario, $senha) {
        $this->usuarioCadastrado = $usuario;
        $this->senhaCadastrada = $senha;
    }

    // Valida senha
    public function validarSenha($senhaInformada) {
        if ($senhaInformada === $this->senhaCadastrada) {
            return true;
        } else {
            $this->tentativas++;
            return false;
        }
    }

    // Verifica bloqueio
    public function verificarBloqueio() {
        if ($this->tentativas >= 3) {
            return "Conta Bloqueada";
        }
        return null;
    }

    // Exibe status do login
    public function exibirStatus($usuarioInformado, $senhaInformada) {

        // Verifica se já está bloqueado
        if ($this->verificarBloqueio()) {
            echo "<strong>Conta Bloqueada</strong>";
            return;
        }

        // Verifica usuário
        if ($usuarioInformado !== $this->usuarioCadastrado) {
            echo "Usuário Não Encontrado";
            return;
        }

        // Verifica senha
        if ($this->validarSenha($senhaInformada)) {
            echo "<strong>Acesso Autorizado</strong>";
        } else {
            if ($this->verificarBloqueio()) {
                echo "<strong>Conta Bloqueada</strong>";
            } else {
                echo "Senha Incorreta (Tentativas: {$this->tentativas})";
            }
        }
    }
}

// ================= TESTE =================

$login = new SistemaLogin("admin", "1234");

// Testes
$login->exibirStatus("admin", "1111");
echo "<br>";
$login->exibirStatus("admin", "2222");
echo "<br>";
$login->exibirStatus("admin", "3333");
echo "<br>";
$login->exibirStatus("admin", "1234"); // já estará bloqueado

?>