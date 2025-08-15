
<?php
//  Um sistema de climatização registra temperaturas em uma fábrica durante 5 horas consecutivas.

$t1 = 8;
$t2 = 15;
$t3 = 25;
$t4 = 5;
$t5 = 30;

$temperaturas = [$t1, $t2, $t3, $t4, $t5];

echo "<h2>Temperatura da Semana</h2>";

echo "<ul>";


foreach ($temperaturas as $tempAtual) {
    echo "<li>Temperatura: {$tempAtual}°C - ";

    if ($tempAtual >= 25) {
        echo "Elevada";
    } elseif ($tempAtual <= 10) {
        echo "Muito frio";
    } else {
        echo "Agradável";
    }

    echo "</li>";
}

$media = array_sum($temperaturas) / count($temperaturas);

echo "<li><strong>Média das temperaturas: " . number_format($media, 2, ',', '.') . "°C</strong></li>";

echo "</ul>";
?>


<?php
// Uma escola deseja exibir a tabuada de um número específico e informar se o resultado é par ou ímpar.

$numero = 9;

echo "<h2>Tabuada do {$numero}</h2>";
echo "<ul>";

for ($i = 1; $i <= 10; $i++) {
    $resultado = $numero * $i;

    if ($resultado % 2 == 0) {
        $tipo = "Par";
    } else {
        $tipo = "Ímpar";
    }

    echo "<li>{$numero} x {$i} = {$resultado} - {$tipo}</li>";
}

echo "</ul>";
?>



<?php
// - Uma loja deseja calcular o valor total de uma compra de 5 produtos com preços fixos definidos no código.
$p1 = 28;
$p2 = 115;
$p3 = 73;
$p4 = 308;
$p5 = 255;

$total = $p1 + $p2 + $p3 + $p4 + $p5;

echo "<h2>Resumo da Compra</h2>";
echo "Total da compra: R$ " . number_format($total, 2, ',', '.') . "<br>";

if ($total > 200) {
    $desconto = $total * 0.10; 
    $final = $total - $desconto;

    echo "Desconto aplicado: R$ " . number_format($desconto, 2, ',', '.') . "<br>";
    echo "<strong>Valor final com desconto: R$ " . number_format($final, 2, ',', '.') . "</strong>";
}
?>



<?php
//Um grupo de pessoas tem suas idades definidas no código. O objetivo é classificar cada pessoa.
$p1 = 8;
$p2 = 15;
$p3 = 25;
$p4 = 62;
$p5 = 40;

$idades = [$p1, $p2, $p3, $p4, $p5];

$qtdCrianca = 0;
$qtdAdolescente = 0;
$qtdAdulto = 0;
$qtdIdoso = 0;

echo "<h2>Classificação por Idade</h2>";
echo "<ul>";

foreach ($idades as $idade) {
    echo "<li>Idade: {$idade} - ";

    if ($idade < 13) {
        echo "Criança";
        $qtdCrianca++;
    } elseif ($idade >= 13 && $idade <= 19) {
        echo "Adolescente";
        $qtdAdolescente++;
    } elseif ($idade >= 20 && $idade <= 59) {
        echo "Adulto";
        $qtdAdulto++;
    } else {
        echo "Idoso";
        $qtdIdoso++;
    }

    echo "</li>";
}

echo "</ul>";

echo "<h3>Resumo das Categorias</h3>";
echo "Crianças: {$qtdCrianca}<br>";
echo "Adolescentes: {$qtdAdolescente}<br>";
echo "Adultos: {$qtdAdulto}<br>";
echo "Idosos: {$qtdIdoso}<br>";
?>