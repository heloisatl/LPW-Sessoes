<?php
require_once(__DIR__ . "/../../util/config.php");
require_once(__DIR__ . "/../../controller/SessaoController.php");

$sessaoController = new SessaoController();
$mensagem = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $resultado = $sessaoController->remover();
    $mensagem = $resultado['message'];
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php include_once(__DIR__ . "/../include/header.php"); ?>
    <title>Remover Sessão - Mercadinho PHP</title>
</head>
<body>
    <?php include_once(__DIR__ . "/../include/menu.php"); ?>
    
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h4 class="mb-0">🧺 Esvaziar Carrinho</h4>
                    </div>
                    <div class="card-body">
                        <?php if($mensagem): ?>
                            <div class="alert alert-<?= strpos($mensagem, 'Erro') !== false ? 'danger' : 'success' ?>">
                                <?= $mensagem ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="alert alert-warning">
                            <strong>Atenção!</strong> Esta ação irá remover completamente a sessão e todos os dados armazenados.
                        </div>
                        
                        <form method="POST">
                            <p class="text-center">Tem certeza que deseja esvaziar o carrinho?</p>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-danger">Sim, Esvaziar Carrinho</button>
                                <a href="<?= URL_BASE ?>/index.php" class="btn btn-secondary">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include_once(__DIR__ . "/../include/footer.php"); ?>
</body>
</html>