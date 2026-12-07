<?php

namespace App\Libraries;

use Config\Database;

/**
 * Reglas comunes de compras, ventas y movimientos.
 *
 * El stock se controla por VARIANTE y siempre en la unidad de control del
 * producto. La variante de cada compra o venta se toma de la presentación
 * elegida (presentacion_producto.id_variante).
 *
 * Copiar en: app/Libraries/InventarioService.php
 */
class InventarioService
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    /**
     * Texto que identifica una variante: marca · color · código.
     */
    public static function etiquetaVariante(array $fila): string
    {
        $partes = array_filter([
            $fila['nombre_marca'] ?? '',
            $fila['nombre_color'] ?? '',
            $fila['codigo_variante'] ?? '',
        ]);

        if (!empty($partes)) {
            return implode(' · ', $partes);
        }

        if (!empty($fila['descripcion_variante'])) {
            return $fila['descripcion_variante'];
        }

        return 'Variante única';
    }

    /**
     * Variantes activas indexadas por id_variante.
     */
    public function variantesActivas(): array
    {
        $filas = $this->db->table('producto_variante pv')
            ->select('pv.id_variante, pv.id_producto, pv.codigo_variante, pv.descripcion_variante, ma.nombre_marca, co.nombre_color')
            ->join('marca ma', 'ma.id_marca = pv.id_marca', 'left')
            ->join('color co', 'co.id_color = pv.id_color', 'left')
            ->where('pv.estado', 1)
            ->orderBy('pv.id_variante', 'ASC')
            ->get()
            ->getResultArray();

        $resultado = [];

        foreach ($filas as $fila) {
            $fila['etiqueta'] = self::etiquetaVariante($fila);
            $resultado[(int) $fila['id_variante']] = $fila;
        }

        return $resultado;
    }

    /**
     * Variantes activas agrupadas por producto: [id_producto => [variantes]].
     */
    public function variantesPorProducto(?array $variantes = null): array
    {
        $variantes = $variantes ?? $this->variantesActivas();
        $porProducto = [];

        foreach ($variantes as $variante) {
            $porProducto[(int) $variante['id_producto']][] = $variante;
        }

        return $porProducto;
    }

    /**
     * Presentaciones que se pueden comprar o vender, cada una con su variante
     * resuelta (id_variante y variante). Se omiten las que no tienen una
     * variante activa que se pueda determinar.
     */
    public function presentaciones(): array
    {
        $variantes = $this->variantesActivas();
        $porProducto = $this->variantesPorProducto($variantes);

        $filas = $this->db->table('presentacion_producto')
            ->orderBy('nombre_presentacion', 'ASC')
            ->orderBy('factor_conversion', 'ASC')
            ->get()
            ->getResultArray();

        $resultado = [];

        foreach ($filas as $fila) {
            $idVariante = $this->variantePara($fila, $variantes, $porProducto);

            if ($idVariante === null) {
                continue;
            }

            $fila['id_variante'] = $idVariante;
            $fila['variante'] = $variantes[$idVariante]['etiqueta'];

            $resultado[] = $fila;
        }

        return $resultado;
    }

    /**
     * Variante a la que pertenece una presentación (o null si no se puede
     * determinar o si la variante está inactiva).
     */
    public function resolverVariante(array $presentacion): ?int
    {
        $variantes = $this->variantesActivas();

        return $this->variantePara(
            $presentacion,
            $variantes,
            $this->variantesPorProducto($variantes)
        );
    }

    private function variantePara(array $presentacion, array $variantes, array $porProducto): ?int
    {
        if (!empty($presentacion['id_variante'])) {
            $id = (int) $presentacion['id_variante'];

            return isset($variantes[$id]) ? $id : null;
        }

        // Presentación general: sirve solo si el producto tiene una única variante.
        $lista = $porProducto[(int) $presentacion['id_producto']] ?? [];

        return count($lista) === 1 ? (int) $lista[0]['id_variante'] : null;
    }

    /**
     * Stock actual de todas las variantes: [id_variante => stock].
     */
    public function stockPorVariante(): array
    {
        $filas = $this->db->table('movimiento_inventario')
            ->select('id_variante, tipo_movimiento, SUM(cantidad) AS total')
            ->where('id_variante IS NOT NULL', null, false)
            ->groupBy(['id_variante', 'tipo_movimiento'])
            ->get()
            ->getResultArray();

        $stock = [];

        foreach ($filas as $fila) {
            $id = (int) $fila['id_variante'];
            $stock[$id] = $stock[$id] ?? 0;

            if (strtolower($fila['tipo_movimiento']) === 'entrada') {
                $stock[$id] += (float) $fila['total'];
            } elseif (strtolower($fila['tipo_movimiento']) === 'salida') {
                $stock[$id] -= (float) $fila['total'];
            }
        }

        return $stock;
    }

    /**
     * Stock actual de una variante.
     */
    public function stockDeVariante(int $idVariante): float
    {
        $filas = $this->db->table('movimiento_inventario')
            ->select('tipo_movimiento, SUM(cantidad) AS total')
            ->where('id_variante', $idVariante)
            ->groupBy('tipo_movimiento')
            ->get()
            ->getResultArray();

        $stock = 0.0;

        foreach ($filas as $fila) {
            if (strtolower($fila['tipo_movimiento']) === 'entrada') {
                $stock += (float) $fila['total'];
            } elseif (strtolower($fila['tipo_movimiento']) === 'salida') {
                $stock -= (float) $fila['total'];
            }
        }

        return $stock;
    }
}