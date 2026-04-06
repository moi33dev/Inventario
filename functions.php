<?php
/**
 * Retorna un saludo según la hora del servidor.
 */
function saludoDinamico() {
    $hora = date('H');
    if ($hora < 12) {
        return "¡Buenos días!";
    } elseif ($hora < 19) {
        return "¡Buenas tardes!";
    } else {
        return "¡Buenas noches!";
    }
}
?>