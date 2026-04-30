<?php
function acumulador($variavel, $variavelAcumulada){
    return $variavelAcumulada+=$variavel;
}
function calculaPercentual($valor, $totalDespesas){
    if($totalDespesas == 0){
        return 0;
    }

    return abs($valor)*100/abs($totalDespesas);
}

function formataValor($valor){
    return "R$ " . number_format($valor, 2, ",", ".");
}

function formataPorcentagem($valor){
    return number_format($valor, 2, ",", ".") . "%";
}
?>
