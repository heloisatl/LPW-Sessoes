<?php
require_once(__DIR__ . "/../../util/config.php");
?>
<nav class="navbar navbar-expand-md navbar-dark bg-dark px-3">
    <a class="navbar-brand" href="<?= URL_BASE ?>">
        🍎 Mercadinho PHP
    </a>

    <button class="navbar-toggler" type="button"
        data-bs-toggle="collapse" data-bs-target="#navSite">
        <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navSite">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link" href="<?= URL_BASE ?>">Início</a>
            </li>
            
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#"
                    id="navDropDown" data-bs-toggle="dropdown">Operações</a>
                <div class="dropdown-menu">
                    <a class="dropdown-item" 
                        href="<?= URL_BASE ?>/view/shop-items/create.php">Adicionar Fruta</a>
                    <a class="dropdown-item" 
                        href="<?= URL_BASE ?>/view/shop-items/alter.php">Alterar Fruta</a>
                    <a class="dropdown-item" 
                        href="<?= URL_BASE ?>/view/shop-items/show.php">Ver Carrinho</a>
                    <a class="dropdown-item" 
                        href="<?= URL_BASE ?>/view/shop-items/remove.php">Esvaziar Carrinho</a>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="#">Sobre</a>
            </li>
        </ul>
    </div>
</nav>