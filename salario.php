<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $valorHora = floatval($_POST["valorHora"]);

    $horasTrabalhadas = floatval($_POST["horasTrabalhadas"]);

    // Cálculo do salário bruto

    $salarioBruto = $valorHora * $horasTrabalhadas;

    // Verificação do imposto

    if ($salarioBruto > 2000) {

        $imposto = $salarioBruto * 0.05;

    } else {

        $imposto = 0;

    }

    // Salário líquido

    $salarioLiquido = $salarioBruto - $imposto;

    // Exibe resultados

    echo "<div style='font-family: Arial; background: #f8f9fa; padding: 20px; width: 350px; margin: 30px auto; border: 1px solid #ccc; border-radius: 8px;'>";

    echo "<h3 style='text-align:center;'>Resultado</h3>";

    echo "<p><strong>Imposto pago:</strong> R$ " . number_format($imposto, 2, ',', '.') . "</p>";

    echo "<p><strong>Salário líquido:</strong> R$ " . number_format($salarioLiquido, 2, ',', '.') . "</p>";

    echo "<a href='salario.html' style='display:block; margin-top:15px; text-align:center; text-decoration:none; background:#28a745; color:white; padding:10px; border-radius:5px;'>Voltar</a>";

    echo "</div>";

}

?>
 