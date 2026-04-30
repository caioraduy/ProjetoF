<?php
session_start();
require "funcoes.php";
$fezLogin = $_SESSION['logado'] ?? null;
$usuario = $_SESSION['usuario'] ?? null;
$nome = $_SESSION['nome'] ?? null;
if (!$fezLogin) {
    header("Location: login.php");
    exit;
}
$_SESSION['ListaTransacoes'] ??= [];
$_SESSION['receitaAcumulada'] ??= 0;
$_SESSION['despesaAcumulada'] ??= 0;
$_SESSION['saldo'] ??= 0;
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $tipoItem = $_POST['tipo'] ?? null;
    $valorItem =  $_POST['valor'] ?? null ;
    $descricaoItem = $_POST['descricao'] ?? null;
    
    if (!empty($tipoItem) && !empty($valorItem) && !empty(trim($descricaoItem))) {
        $valorItem = (float) $valorItem; 
        if ($tipoItem === "Despesa") {
            $valorItem = -$valorItem;
            $_SESSION['despesaAcumulada'] = acumulador($valorItem, $_SESSION['despesaAcumulada']);
        } elseif ($tipoItem === "Receita") {
            $_SESSION['receitaAcumulada'] = acumulador($valorItem, $_SESSION['receitaAcumulada']);
        }
        $_SESSION['saldo'] += $valorItem;
        $percentual = null;
        $_SESSION['ListaTransacoes'][] = [
            $descricaoItem,
            $valorItem,
            $tipoItem,
            $percentual,
            date("d/m/Y H:i")
        ];
    }else{
        $mensagemErro = "Erro, Entre com todos os valores";
    }
}
?>
<link rel="stylesheet" href="dashboard.css?v=<?= time() ?>">

<main class="main-container">
    <header class="app-header">
        <div class="logo">Banco Itau</div>
        <div class="user-area">
            Olá, <?= $_SESSION['nome'] ?? 'Visitante' ?>
            <a href="logout.php" class="btn-sair">Sair</a>
        </div>
    </header>

    <section class="cards-totais">
        <div class="card-total receita">
            <div class="label">Total Receitas</div>
            <div class="valor"><?= formataValor($_SESSION['receitaAcumulada']) ?></div>
        </div>
        <div class="card-total despesa">
            <div class="label">Total Despesas</div>
            <div class="valor"><?= formataValor($_SESSION['despesaAcumulada']) ?></div>
        </div>
        <div class="card-total saldo">
            <div class="label">Saldo Disponível</div>
            <div class="valor"><?= formataValor($_SESSION['saldo']) ?></div>
        </div>
    </section>

    <section class="card-form">
        <div class="form-header">Nova Transação</div>
        <form action="" method="post" class="form-body">
            <div class="form-field">
                <label>Descrição</label>
                <input type="text" name="descricao">
            </div>
            <div class="form-field">
                <label>Valor</label>
                <input type="number" name="valor">
            </div>
            <div class="form-field">
                <label>Tipo</label>
                <select name="tipo">
                    <option value="Despesa">Despesa</option>
                    <option value="Receita">Receita</option>
                </select>
            </div>
            <input type="submit" value="Adicionar" class="btn-adicionar">
        </form>
    </section>

    <div class="link-historico-wrapper">
        <a href="historico.php" class="btn-historico">Visualizar histórico</a>
    </div>
</main>

<footer class="app-footer">
    Banco Itau 2026
</footer>
