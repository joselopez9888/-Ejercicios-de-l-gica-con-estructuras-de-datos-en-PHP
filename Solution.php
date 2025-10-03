<?php

class Solution {

    /**
     * @param String $s
     * @return Integer
     */
    function lengthOfLongestSubstring($s) {
        // Mapa para almacenar la última posición vista de cada carácter.
        // $charMap -> [carácter => índice]
        $charMap = [];
        
        // Puntero izquierdo de la ventana.
        $left = 0;
        
        // Longitud máxima encontrada hasta ahora.
        $maxLength = 0;
        
        $length = strlen($s);

        // Iteramos sobre la cadena con el puntero derecho.
        for ($right = 0; $right < $length; $right++) {
            $char = $s[$right];

            // Si el carácter ya está en el mapa y su última posición está
            // DENTRO de la ventana actual (>= $left), tenemos una repetición.
            if (isset($charMap[$char]) && $charMap[$char] >= $left) {
                // Movemos el inicio de la ventana (puntero izquierdo)
                // a la posición siguiente a la última aparición del carácter repetido.
                $left = $charMap[$char] + 1;
            }
            
            // Actualizamos la última posición vista del carácter actual.
            $charMap[$char] = $right;
            
            // Calculamos la longitud de la ventana actual y actualizamos la máxima.
            $currentLength = $right - $left + 1;
            $maxLength = max($maxLength, $currentLength);
        }
        
        return $maxLength;
    }
}
