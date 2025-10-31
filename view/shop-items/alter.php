<?php
require_once(__DIR__ . "/../../util/config.php");
require_once(__DIR__ . "/../../controller/SessaoController.php");

$sessaoController = new SessaoController();
$mensagem = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $novaFruta = $_POST['nova_fruta'] ?? '';
    
    if(!empty($novaFruta)) {
        $resultado = $sessaoController->alterar($novaFruta);
        $mensagem = $resultado['message'];
    } else {
        $mensagem = "Por favor, digite o nome da nova fruta!";
    }
}

$valorAtual = $sessaoController->getValorAtual();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php include_once(__DIR__ . "/../include/header.php"); ?>
    <title>Alterar Fruta - Mercadinho PHP</title>
</head>
<body>
    <?php include_once(__DIR__ . "/../include/menu.php"); ?>
    
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">🍎 Alterar Fruta do Carrinho</h4>
                    </div>
                    <div class="card-body">
                        <?php if($mensagem): ?>
                            <div class="alert alert-<?= strpos($mensagem, 'Erro') !== false ? 'danger' : 'warning' ?>">
                                <?= $mensagem ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if($valorAtual): ?>
                            <div class="alert alert-info">
                                <strong>Fruta atual:</strong> <?= $valorAtual ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label for="nova_fruta" class="form-label">Qual fruta você quer colocar no lugar?</label>
                                <input type="text" class="form-control" id="nova_fruta" name="nova_fruta" 
                                       placeholder="Ex: Morango, Uva, Abacaxi..." required>
                            </div>
                            <button type="submit" class="btn btn-warning">Alterar Fruta</button>
                            <a href="<?= URL_BASE ?>/index.php" class="btn btn-secondary">Voltar</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include_once(__DIR__ . "/../include/footer.php"); ?>
</body>
</html>