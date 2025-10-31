<?php
require_once(__DIR__ . "/../util/config.php");

class SessaoController {
    
    public function criar($valor) {
        if(isset($_SESSION[SESSION_KEY])) {
        //array associativo
            return ["success" => false, "message" => "Erro: Já existe um valor na sessão!"];
        } else {
            $_SESSION[SESSION_KEY] = $valor;
            return ["success" => true, "message" => "Valor criado com sucesso!"];
        }
    }
    
    public function alterar($novoValor) {
        if(isset($_SESSION[SESSION_KEY])) {
            $_SESSION[SESSION_KEY] = $novoValor;
            return ["success" => true, "message" => "Valor alterado com sucesso!"];
        } else {
            return ["success" => false, "message" => "Erro: Sessão ainda não foi criada!"];
        }
    }
    
    public function remover() {
        if(isset($_SESSION[SESSION_KEY])) {
            unset($_SESSION[SESSION_KEY]); //remove da memória
            session_destroy();
            return ["success" => true, "message" => "Sessão removida com sucesso!"];
        } else {
            return ["success" => false, "message" => "Erro: Não há sessão para remover!"];
        }
    }

    public function exibir() {
        if(isset($_SESSION[SESSION_KEY])) {
            return ["success" => true, "message" => "Valor atual: " . $_SESSION[SESSION_KEY]];
        } else {
            return ["success" => false, "message" => "Sessão não existe!"];
        }
    }
    
    public function sessaoExiste() {
        return isset($_SESSION[SESSION_KEY]);
    }
    
    public function getValorAtual() {
        return isset($_SESSION[SESSION_KEY]) ? $_SESSION[SESSION_KEY] : null;
    }
}
?>