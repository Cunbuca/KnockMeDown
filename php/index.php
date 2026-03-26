<?php
$IsEven;
$number1;
$resultado;
$i;
$TabuadaChose;

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KnockMeDown</title>
</head>

<body>
    <Form action="" method="get">
        <fieldset>
            <legend>01 IsEven?</legend>
            <input type="number" name="even" required><br><br>
            <button>Send</button><br><br>
            Resposta:
            <?php
            if (isset($_GET["even"])) {
                $number1 = $_GET["even"];
                if ($number1 % 2 == 0) {
                    $IsEven = "True";
                } else {
                    $IsEven = "False";
                }

                echo $IsEven;
            }
            ?>
        </fieldset>
    </Form>

    <Form action="" method="get">
        <fieldset>
            <legend>02 Tabuada</legend>
            <input type="number" name="TabuadaChose" required><br><br>
            <button>Send</button><br><br>
            Tabuada: <br>
            <?php
            if (isset($_GET["TabuadaChose"])) {
                $TabuadaChose = $_GET["TabuadaChose"];
                for ($i = 1; $i <= 10; $i++) {
                    $resultado = $i * $TabuadaChose;
                    echo "$TabuadaChose x $i = $resultado <br>";
                }
            }
            ?>
        </fieldset>
    </Form>

    <Form action="" method="get">
        <fieldset>
            <legend>03 ListaDeCompras</legend>
            <h1>Lista de Compras</h1>
            <?php
            $itens = ["Mandioca", "Pepino", "Beringela", "Cenoura", "Banana"];
            echo "<ul>";
            foreach ($itens as $item) {
                echo "<li>$item</li>";
            }
            echo "</ul>";
            ?>
        </fieldset>
    </Form>

    <Form action="" method="get">
        <fieldset>
            <legend>04 Cálculo de Reajuste</legend>
            <label for="Salario">Salario</label><br>
            <input type="number" name="Salario" required><br>
            <label for="Reajuste">Reajuste</label><br>
            <input type="number" name="Reajuste" required>%<br><br>
            <button>Send</button><br><br>
            <?php
            if (isset($_GET["Salario"]) and isset($_GET["Reajuste"])) {
                $salario_atual = $_GET["Salario"];
                $aumento = $_GET["Reajuste"];
                $aumento = $aumento / 100;

                $novo_salario = $salario_atual + ($salario_atual * $aumento);

                echo "Salário anterior: R$ " . number_format($salario_atual, 2, ',', '.');
                echo "<br>Novo salário: R$ " . number_format($novo_salario, 2, ',', '.');
            }
            ?>
        </fieldset>
    </Form>
    <Form action="" method="get">
        <fieldset>
            <legend>05 Classificação de Idade</legend>
            <input type="number" name="idade" required><br><br>
            <button>Send</button><br><br>
            Resposta:
            <?php
            if (isset($_GET["idade"])) {
                $idade = $_GET["idade"];
                if ($idade < 12) {
                    echo "Criança";
                } elseif ($idade >= 12 && $idade <= 17) {
                    echo "Adolescente";
                } else {
                    echo "Adulto";
                }
            }
            ?>
        </fieldset>
    </Form>
    <Form action="" method="get">
        <fieldset>
            <legend>06 Contagem Regressiva</legend>
            <input type="number" name="tempo" required><br><br>
            <button>Send</button><br><br>
            Resposta:
            <?php
            if (isset($_GET["tempo"])) {
                $i =  $_GET["tempo"];

                while ($i >= 0) {
                    echo "Lançamento em: $i... <br>";
                    $i--;
                }
                echo "FOGO! 🚀";
            }
            ?>
        </fieldset>
    </Form>
    <Form action="" method="get">
        <fieldset>
            <legend>07 Média de Notas ETEC</legend>
            <?php
            $notas = [10, 8, 9, 7];
            $soma = array_sum($notas);
            $media = $soma / count($notas);

            echo "Média final: $media <br>";
            echo ($media >= 6) ? "Situação: Aprovado" : "Situação: Retido";
            ?>
        </fieldset>
    </Form>
    <Form action="" method="get">
        <fieldset>
            <legend>08 Array Associativo de Aluno</legend>
            <?php
            $aluno = [
                "nome"  => "Vinicius Alfinitp",
                "RM"    => "24245",
                "curso" => "DS"
            ];

            echo "O aluno está matriculado em: " . $aluno['curso'];
            ?>
        </fieldset>
    </Form>
    <Form action="" method="get">
        <fieldset>
            <legend>09 Percorrendo com Chave/Valor</legend>
            <?php
            $aluno = [
                "Nome"  => "Vinicius Alfinitp",
                "RM"    => "24245",
                "Curso" => "DS"
            ];

            foreach ($aluno as $campo => $valor) {
                echo "<strong>$campo:</strong> $valor <br>";
            }
            ?>
        </fieldset>
    </Form>

    <Form action="" method="get">
        <fieldset>
            <legend>10 Filtro de Números</legend>
            <input type="number" name="numero2" required><br><br>
            <button>Send</button><br><br>
            <?php
            if (isset($_GET["numero2"])) {
                $numero2 =  $_GET["numero2"];
                if ($numero2 <= 20) {
                    echo "Números divisíveis por $numero2 até 20: <br>";
                    for ($i = 1; $i <= 20; $i++) {
                        if ($i % $numero2 == 0) {
                            echo "- $i <br>";
                        }
                    }
                } else {
                    echo "Numero maior que 20";
                }
            }
            ?>
        </fieldset>
    </Form>

</body>

</html>