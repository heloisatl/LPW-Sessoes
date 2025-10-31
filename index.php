<?php
require_once(__DIR__ . "/util/config.php");
require_once(__DIR__ . "/controller/SessaoController.php");

$sessaoController = new SessaoController();
$temSessao = $sessaoController->sessaoExiste();
$valorAtual = $sessaoController->getValorAtual();

// Inclusão do HTML do header
include_once(__DIR__ . "/view/include/header.php");
// Inclusão do HTML do menu
include_once(__DIR__ . "/view/include/menu.php");
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="jumbotron bg-light p-5 rounded">
                <h1 class="display-4">🍇 Mercadinho PHP - Sistema de Sessões</h1>
                <p class="lead">Bem-vindo ao sistema de gerenciamento de sessões que merece um A!!! Aqui você pode praticar as 4 operações básicas com sessões em PHP. </p>
                <hr class="my-4">
                
                <?php if($temSessao && $valorAtual): ?>
                    <div class="alert alert-success">
                        <h5> Status do Carrinho</h5>
                        <p class="mb-0"><strong>Fruta atual:</strong> <?= $valorAtual ?></p>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <h5>Status do Carrinho</h5>
                        <p class="mb-0">Nenhuma fruta no carrinho. Use "Adicionar Fruta" para começar!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-3 mb-3">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-plus-circle fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Adicionar Fruta</h5>
                    <p class="card-text">Crie um novo valor na sessão</p>
                    <a href="<?= URL_BASE ?>/view/shop-items/create.php" class="btn btn-success">Acessar</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-edit fa-3x text-warning mb-3"></i>
                    <h5 class="card-title">Alterar Fruta</h5>
                    <p class="card-text">Modifique o valor da sessão</p>
                    <a href="<?= URL_BASE ?>/view/shop-items/alter.php" class="btn btn-warning">Acessar</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-eye fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Ver Carrinho</h5>
                    <p class="card-text">Exiba o valor armazenado</p>
                    <a href="<?= URL_BASE ?>/view/shop-items/show.php" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                    <h5 class="card-title">Esvaziar Carrinho</h5>
                    <p class="card-text">Remova a sessão completamente</p>
                    <a href="<?= URL_BASE ?>/view/shop-items/remove.php" class="btn btn-danger">Acessar</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include_once(__DIR__ . "/view/include/footer.php");
?>