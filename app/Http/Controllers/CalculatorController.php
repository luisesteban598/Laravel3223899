<?php

namespace App\Http\Controllers;

class CalculatorController extends Controller
{
    public function sumar($num1, $num2)
    {
        // Suma simple: num1 + num2
        $result = $num1 + $num2;

        return $result;
    }

    public function restar($num1, $num2)
    {
        // Resta simple: num1 - num2
        $result = $num1 - $num2;

        return $result;
    }

    public function multiplicar($num1, $num2)
    {
        // Multiplicación simple: num1 * num2
        $result = $num1 * $num2;

        return $result;
    }

    public function dividir($num1, $num2)
    {
        // Verificamos que el divisor no sea cero
        if ($num2 == 0) {
            return response("No se puede dividir entre cero.", 400);
        }

        // División simple: num1 / num2
        $result = $num1 / $num2;

        return $result;
    }

    public function cuadratica($a, $b, $c)
    {
        // Ecuación de segundo grado: ax^2 + bx + c = 0
        $discriminante = pow($b, 2) - (4 * $a * $c);

        if ($discriminante < 0) {
            return "La ecuación no tiene soluciones reales (discriminante negativo).";
        }

        $x1 = (-$b + sqrt($discriminante)) / (2 * $a);
        $x2 = (-$b - sqrt($discriminante)) / (2 * $a);

        return "Los resultados son: x1 = " . $x1 . " y x2 = " . $x2;
    }

    // Área del cuadrado: lado^2
    public function areaCuadrado($lado)
    {
        $area = $lado * $lado;
        return "Área del cuadrado: " . $area;
    }

    // Área del rectángulo: base * altura
    public function areaRectangulo($base, $altura)
    {
        $area = $base * $altura;
        return "Área del rectángulo: " . $area;
    }

    // Área del triángulo: 1/2 * base * altura
    public function areaTriangulo($base, $altura)
    {
        $area = ($base * $altura) / 2;
        return "Área del triángulo: " . $area;
    }

    // Área del paralelogramo: base * altura
    public function areaParalelogramo($base, $altura)
    {
        $area = $base * $altura;
        return "Área del paralelogramo: " . $area;
    }

    // Área del círculo: π * radio^2
    public function areaCirculo($radio)
    {
        $area = pi() * pow($radio, 2);
        return "Área del círculo: " . $area;
    }

    // Área del trapecio: (base mayor + base menor) * altura / 2
    public function areaTrapecio($baseMayor, $baseMenor, $altura)
    {
        $area = ($baseMayor + $baseMenor) * $altura / 2;
        return "Área del trapecio: " . $area;
    }
}
