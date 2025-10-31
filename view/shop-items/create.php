<?php
require_once(__DIR__ . "/../../util/config.php");
require_once(__DIR__ . "/../../controller/SessaoController.php");

$sessaoController = new SessaoController();
$mensagem = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fruta = $_POST['fruta'] ?? '';
    
    if(!empty($fruta)) {
        $resultado = $sessaoController->criar($fruta);
        $mensagem = $resultado['message'];
    } else {
        $mensagem = "Por favor, digite o nome de uma fruta!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php include_once(__DIR__ . "/../include/header.php"); ?>
    <title>Criar Fruta - Mercadinho PHP</title>
</head>
<body>
    <?php include_once(__DIR__ . "/../include/menu.php"); ?>
    
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">🍌 Adicionar Fruta ao Carrinho</h4>
                    </div>
                    <div class="card-body">
                        <?php if($mensagem): ?>
                            <div class="alert alert-<?= strpos($mensagem, 'Erro') !== false ? 'danger' : 'success' ?>">
                                <?= $mensagem ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label for="fruta" class="form-label">Qual fruta você deseja adicionar?</label>
                                <input type="text" class="form-control" id="fruta" name="fruta" 
                                       placeholder="Ex: Banana, Maçã, Laranja..." required>
                            </div>
                            <button type="submit" class="btn btn-success">Adicionar Fruta</button>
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