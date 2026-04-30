<?php
    session_start();
    require "funcoes.php";

    $fezLogin = $_SESSION['logado'] ?? null;
    $usuario = $_SESSION['usuario'] ?? null;
    $nome = $_SESSION['nome'] ?? null;

    if(!$fezLogin){
        header("Location: login.php");
        exit;
    }

    if($_SERVER['REQUEST_METHOD'] === "POST"){
        if(isset($_POST["Apagar"])){
            unset($_SESSION['saldo']);
            unset($_SESSION['ListaTransacoes']);
            unset($_SESSION['receitaAcumulada']);
            unset($_SESSION['despesaAcumulada']);
        }
    }
?>
<link rel="stylesheet" href="historico.css">
<header class="app-header">
    <div class="logo">Banco Itau</div>
    <div class="user-area">
        Ola, <?= $_SESSION['nome'] ?? 'Visitante' ?>
        <a href="logout.php" class="btn-sair">Sair</a>
    </div>
</header>

<main class="main-container">
    <section class="historico-card">

        <div class="historico-header">
            <h2>Historico de Movimentacoes</h2>
            <div class="historico-actions">
                <a href="index.php" class="btn-voltar">Voltar</a>
                <form action="" method="post" style="display:inline;">
                    <input type="submit" value="Zerar" name="Apagar" class="btn-zerar">
                </form>
            </div>
        </div>

        <table class="historico-table">
            <tr>
                <th>Descricao</th>
                <th>Valor (R$)</th>
                <th>Tipo</th>
                <th>Porcentagem (%)</th>
                <th>Data</th>
            </tr>
<?php
    if(isset($_SESSION['ListaTransacoes'])){
        foreach ($_SESSION['ListaTransacoes'] as $key => $transacao) {
            echo "<tr>";
            foreach ($transacao as $key2 => $detalhes) {
                if($key2 == 1){
                    $detalhes = formataValor($detalhes);
                }elseif($key2 == 3){
                    if($transacao[2] === "Despesa"){
                        $detalhes = formataPorcentagem(
                            calculaPercentual($transacao[1], $_SESSION['despesaAcumulada'] ?? 0)
                        );
                    }else{
                        $detalhes = "-";
                    }
                }
                echo "<td>{$detalhes}</td>";
            }
            echo "</tr>";
        }
    }
?>
    </table>

</section>

</main>

<footer class="app-footer">
    Banco Itau 2026
</footer>
