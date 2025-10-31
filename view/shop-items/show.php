<?php
require_once(__DIR__ . "/../../util/config.php");
require_once(__DIR__ . "/../../controller/SessaoController.php");

$sessaoController = new SessaoController();
$resultado = $sessaoController->exibir();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php include_once(__DIR__ . "/../include/header.php"); ?>
    <title>Ver Carrinho - Mercadinho PHP</title>
</head>
<body>
    <?php include_once(__DIR__ . "/../include/menu.php"); ?>
    
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">🛒 Ver Carrinho</h4>
                    </div>
                    <div class="card-body text-center">
                        <div class="alert alert-<?= $resultado['success'] ? 'info' : 'warning' ?>">
                            <h5><?= $resultado['message'] ?></h5>
                        </div>
                        
                        <?php if($resultado['success']): ?>
                            <div class="mt-3">
                                <i class="fas fa-shopping-cart fa-3x text-primary mb-3"></i>
                                <p class="lead">Sua fruta está guardada com segurança!</p>
                            </div>
                        <?php else: ?>
                            <div class="mt-3">
                                <i class="fas fa-cart-arrow-down fa-3x text-warning mb-3"></i>
                                <p class="lead">Adicione uma fruta ao carrinho para começar!</p>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mt-4">
                            <a href="<?= URL_BASE ?>/index.php" class="btn btn-primary">Voltar ao Início</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include_once(__DIR__ . "/../include/footer.php"); ?>
</body>
</html>