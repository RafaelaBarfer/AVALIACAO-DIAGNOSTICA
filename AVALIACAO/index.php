
<?php

/* QUESTAO 1*/

$tempUm = 10;
$tempDois = 20;
$tempTres = 30;
$tempQuatro = 40;
$tempCinco = 50;
$media = 0;

echo "-QUESTÃO 1";
echo "<br>";
echo" <br> Temperatura 1: " . $tempUm . " graus"; 
echo"<br>";
echo"Temperatura 2: " . $tempDois . " graus";
echo"<br>";
echo"Temperatura 3: " . $tempTres . " graus";
echo"<br>";
echo"Temperatura 4: " . $tempQuatro . " graus";
echo"<br>";
echo"Temperatura 5: " . $tempCinco . " graus";
echo"<br>";
echo"<br>";

if ($tempUm > 30) {

    echo "Alerta: temperatura 1 alta!";} 
    elseif ( $tempUm < 15) { 
    echo "Alerta: temperatura 1 baixa!";}
    else {
        echo "Temperatura 1 normal";
    }

    echo"<br>";

    if ($tempDois > 30) {

    echo "Alerta: temperatura 2 alta!";} 
    elseif ( $tempDois < 15) { 
    echo "Alerta: temperatura 2 baixa!";}
    else {
        echo "Temperatura 2 normal";
    }

    echo"<br>";

    if ($tempTres > 30) {

    echo "Alerta: temperatura 3 alta!";} 
    elseif ( $tempTres < 15) { 
    echo "Alerta: temperatura 3 baixa!";}
    else {
        echo "Temperatura 3 normal";
    }

    echo"<br>";

    if ($tempQuatro > 30) {

    echo "Alerta: temperatura 4 alta!";} 
    elseif ( $tempQuatro < 15) { 
    echo "Alerta: temperatura 4 baixa!";}
    else {
        echo "Temperatura 4 normal";
    }

    echo"<br>";

    if ($tempCinco > 30) {

    echo "Alerta: temperatura 5 alta!";} 
    elseif ( $tempCinco < 15) { 
    echo "Alerta: temperatura 5 baixa!";}
    else {
        echo "Temperatura 5 normal";
    }
echo"<br>";
$media = ($tempUm + $tempDois + $tempTres + $tempQuatro + $tempCinco)/5;
echo "Media das temperaturas é: " . $media ;

/* QUESTAO 2*/

echo "<br>";
echo " <br> -QUESTÃO 2";
$num = 2;
$i = 0;
$mult = 0;

for ($i = 1; $i < 11; $i++) {
$mult = $i * $num;
echo "<br>";
echo "<br>";
if($mult%2== 0) { 
    echo $mult . ": É numero par";
} else { 
    echo $mult .": É numero impar";
}
}

/* QUESTAO 3*/
echo "<br>";
echo " <br> -QUESTÃO 3";
echo "<br>";

$prodUm = 10;
$prodDois = 20;
$prodTres = 30;
$prodQuatro = 40;
$prodCinco = 100;
$total = 0;

$total = $prodUm + $prodDois + $prodTres + $prodQuatro + $prodCinco;

if($total > 200) { 
    $total = $total - ($total * 0.10);
    echo " <br> Valor com desconto: R$ ". $total ;
}else{ 
    echo "<br> Valor final: R$ ". $total ;
}

/* QUESTAO 4*/
echo "<br>";
echo " <br> -QUESTÃO 4";
echo "<br>";
   
$IdaUm = 10;
$IdaDois =14;
$IdaTres = 20;
$IdaQuatro = 30;
$IdaCinco = 70;

if($IdaUm <= 13) { 
    echo "Criança";
} elseif ($IdaUm <=19 && $IdaUm>=13) {
    echo "Adolescente";
} elseif ($IdaUm <=59 && $IdaUm>=20) {
    echo "Adulto";
} else { 
    echo "Idoso";
}

echo "<br>";

if($IdaDois <= 13) { 
    echo "Criança";
} elseif ($IdaDois <=19 && $IdaDois>=13) {
    echo "Adolescente";
} elseif ($IdaDois <=59 && $IdaDois>=20) {
    echo "Adulto";
} else { 
    echo "Idoso";
}

echo "<br>";

if($IdaTres <= 13) { 
    echo "Criança";
} elseif ($IdaTres <=19 && $IdaTres>=13) {
    echo "Adolescente";
} elseif ($IdaTres <=59 && $IdaTres>=20) {
    echo "Adulto";
} else { 
    echo "Idoso";
}

echo "<br>";

if($IdaQuatro <= 13) { 
    echo "Criança";
} elseif ($IdaQuatro <=19 && $IdaQuatro>=13) {
    echo "Adolescente";
} elseif ($IdaQuatro <=59 && $IdaQuatro>=20) {
    echo "Adulto";
} else { 
    echo "Idoso";
}

echo "<br>";

if($IdaCinco <= 13) { 
    echo "Criança";
} elseif ($IdaCinco <=19 && $IdaCinco>=13) {
    echo "Adolescente";
} elseif ($IdaCinco <=59 && $IdaCinco>=20) {
    echo "Adulto";
} else { 
    echo "Idoso";
}

?>