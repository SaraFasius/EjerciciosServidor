<?php

/***
 * @param float $radio El radio de la circunferencia
 * @return float Retorna su longitud
 */
function calcularArea(float $radio):float{
    return ($radio**2)*M_PI;
}


/**
 * @param float $radio El radio de la función en cm
 * @return float Retorna su longitud en centímetros
 */
function calcularLongitud(float $radio):float{
    return (2*M_PI*$radio);
}

