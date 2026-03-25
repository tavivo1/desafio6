<?php
//Nível 1
//1
function exibirCabecalho()
{
    echo "<h1>Sistema de Gestão Escolar</h1>";
}
exibirCabecalho();
//2
function logSimples()
{
    $dataHoje = new DateTime();
    $dataHoje = $dataHoje->format("d/m/Y");
    echo "Log: O sistema iniciou
com sucesso em: $dataHoje";
}
logSimples();
//3
function imprimirBarra()
{
    $barra = "<br>";
    for ($i = 0; $i < 50; $i++) {
        $barra .= "-";
    }
    echo $barra;
}
imprimirBarra();
//4
function exibirCopyright()
{
    echo "<h3>© 2026 - Desenvolvido por Vitor Harthmann</h3>";
}
exibirCopyright();

//Nível 2
//5
function saudar($nome)
{
    echo "Olá $nome, seja bem vindo ao painel<br>";
}
saudar("Vitor");
//6
function calcular($base, $altura)
{
    echo "A área do triângulo é " . $base * $altura;
}
calcular(10, 5);
//7
function formatarMoeda($valor)
{
    $formatado = number_format($valor, 2, ",", ".");
    echo "<br>Valor: R$ $formatado.";
}
formatarMoeda(1500);
//8
function listarCompras($lista)
{
    foreach ($lista as $item) {
        echo "<ul>$item</ul>";
    }
}
$lista = ["maça", "banana", "açucar"];
listarCompras($lista);
//Nível 3
//9
function retornarVersao()
{
    return "v1.0.2";
}
$versao = retornarVersao();
echo $versao;
//10
function gerarCupom()
{
    $cupom = "<br>O seu cupom é: " . rand(1000, 9999)."<br>";
    return $cupom;
}
echo gerarCupom();
//11
function checarStatus()
{
    return true;
}
if (checarStatus()) {
    echo "Conectado";
} else {
    echo "Erro";
}
//12
function retornarConfig(){
    return "<br>".date_default_timezone_get();
}
echo retornarConfig();