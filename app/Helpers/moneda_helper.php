<?php

/**
 * Helper de utilidades numéricas, moneda en guaraníes (Gs.) y fechas.
 *
 * Centraliza la conversión, validación y formato de montos ingresados con
 * separadores de miles mediante puntos (ej.: 10.000, 150.000, 1.250.000),
 * garantizando consistencia entre las vistas HTML, JavaScript y el servidor.
 */

if (!function_exists('parsear_monto_gs')) {
    /**
     * Convierte un monto ingresado en guaraníes (con o sin puntos de miles)
     * a un número flotante válido para cálculos y almacenamiento en base de datos.
     *
     * Ejemplos aceptados:
     * - "10.000"      -> 10000.0
     * - "150.000"     -> 150000.0
     * - "1.250.000"   -> 1250000.0
     * - "Gs. 50.000"  -> 50000.0
     * - "50000.00"    -> 50000.0 (valor proveniente de DECIMAL(10,2))
     * - "150.000,50"  -> 150000.5
     *
     * @param mixed $valor Valor recibido desde el formulario o base de datos.
     *
     * @return float|null Número parseado y redondeado a 2 decimales, o null si es inválido.
     */
    function parsear_monto_gs(mixed $valor): ?float
    {
        if ($valor === null || is_bool($valor) || is_array($valor) || is_object($valor)) {
            return null;
        }

        if (is_int($valor) || is_float($valor)) {
            return is_finite((float) $valor) ? round((float) $valor, 2) : null;
        }

        $texto = trim((string) $valor);

        if ($texto === '') {
            return null;
        }

        // Quitar prefijo monetario si llegara incluido (Gs., G., ₲) y espacios
        $texto = preg_replace('/^(?:gs\.?|g\.?|₲)\s*/iu', '', $texto);
        $texto = str_replace([' ', "\xc2\xa0"], '', (string) $texto);

        if ($texto === '') {
            return null;
        }

        // Caso 1: formato con coma decimal (ej.: "1.250.000,50" o "150,5")
        if (str_contains($texto, ',')) {
            if (!preg_match('/^-?(?:\d{1,3}(?:\.\d{3})+|\d+),\d{1,2}$/', $texto)) {
                return null;
            }

            $normalizado = str_replace(['.', ','], ['', '.'], $texto);

            return round((float) $normalizado, 2);
        }

        // Caso 2: formato con separador de miles por puntos (ej.: "10.000", "1.250.000")
        // Se exige que comience entre 1 y 9 para no confundir decimales tipo "0.001"
        if (preg_match('/^-?[1-9]\d{0,2}(\.\d{3})+$/', $texto)) {
            $normalizado = str_replace('.', '', $texto);

            return round((float) $normalizado, 2);
        }

        // Caso 3: entero puro o decimal estándar con 1 o 2 decimales (ej.: "50000" o "50000.00")
        if (preg_match('/^-?\d+(?:\.\d{1,2})?$/', $texto)) {
            return round((float) $texto, 2);
        }

        return null;
    }
}

if (!function_exists('formatear_gs')) {
    /**
     * Formatea un monto numérico para mostrarlo en guaraníes al usuario.
     *
     * @param mixed $monto      Valor numérico o cadena numérica.
     * @param bool  $conPrefijo Indica si debe anteponerse "Gs. ".
     *
     * @return string Cadena formateada, por ejemplo "Gs. 150.000".
     */
    function formatear_gs(mixed $monto, bool $conPrefijo = true): string
    {
        $numero = parsear_monto_gs($monto);

        if ($numero === null) {
            $numero = is_numeric($monto) ? (float) $monto : 0.0;
        }

        $formateado = number_format(round($numero), 0, ',', '.');

        return $conPrefijo ? 'Gs. ' . $formateado : $formateado;
    }
}

if (!function_exists('formatear_input_gs')) {
    /**
     * Prepara un valor monetario para mostrarse dentro de un campo <input>
     * con separadores de miles por puntos (ej.: 150000 -> "150.000").
     *
     * @param mixed $valor Valor actual del campo o valor old() tras validación.
     *
     * @return string Cadena lista para el atributo value del input.
     */
    function formatear_input_gs(mixed $valor): string
    {
        if ($valor === null || $valor === '') {
            return '';
        }

        $numero = parsear_monto_gs($valor);

        if ($numero === null) {
            return (string) $valor;
        }

        return number_format(round($numero), 0, ',', '.');
    }
}

if (!function_exists('parsear_numero_decimal')) {
    /**
     * Convierte una cantidad o factor de conversión (puede incluir decimales
     * con punto o coma, ej.: "0.01", "2,5", "100") a float.
     *
     * @param mixed $valor Valor recibido desde el formulario.
     *
     * @return float|null Número válido o null si el formato es incorrecto.
     */
    function parsear_numero_decimal(mixed $valor): ?float
    {
        if ($valor === null || is_bool($valor) || is_array($valor) || is_object($valor)) {
            return null;
        }

        if (is_int($valor) || is_float($valor)) {
            return is_finite((float) $valor) ? (float) $valor : null;
        }

        $texto = trim((string) $valor);
        $texto = str_replace([' ', "\xc2\xa0"], '', $texto);

        if ($texto === '') {
            return null;
        }

        // Si usa coma y puntos de miles (ej.: "1.250,50")
        if (str_contains($texto, ',')) {
            if (!preg_match('/^-?(?:\d{1,3}(?:\.\d{3})+|\d+),\d+$/', $texto)) {
                return null;
            }

            $texto = str_replace(['.', ','], ['', '.'], $texto);

            return (float) $texto;
        }

        // Si tiene un único punto decimal estándar (ej.: "0.001", "2.5", "100.00")
        if (preg_match('/^-?\d+(?:\.\d+)?$/', $texto)) {
            return (float) $texto;
        }

        return null;
    }
}

if (!function_exists('fecha_valida_ymd')) {
    /**
     * Comprueba estrictamente si una cadena corresponde a una fecha real
     * con el formato YYYY-MM-DD.
     *
     * @param mixed $fecha Cadena de fecha a validar.
     *
     * @return bool Verdadero si la fecha existe en el calendario.
     */
    function fecha_valida_ymd(mixed $fecha): bool
    {
        if (!is_string($fecha) || trim($fecha) === '') {
            return false;
        }

        $fecha = trim($fecha);
        $objeto = \DateTime::createFromFormat('!Y-m-d', $fecha);

        return $objeto !== false && $objeto->format('Y-m-d') === $fecha;
    }
}
