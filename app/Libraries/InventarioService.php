<?php

namespace App\Libraries;

use Config\Database;

/**
 * Servicio compartido de inventario para compras, ventas y movimientos.
 *
 * Centraliza la resolución de variantes y el cálculo de stock real:
 * - El stock se controla por variante (`id_variante`) y siempre en la unidad
 *   base de control del producto (`producto.id_unidad_base`).
 * - La variante asociada a cada compra o venta se obtiene desde la presentación
 *   elegida (`presentacion_producto.id_variante`) para evitar manipulaciones desde el cliente.
 */
class InventarioService
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    /**
     * Construye una etiqueta legible que identifica una variante: marca · color · código.
     *
     * @param array<string, mixed> $fila Datos de la variante.
     *
     * @return string Etiqueta descriptiva para mostrar en selectores y listados.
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
            return (string) $fila['descripcion_variante'];
        }

        return 'Variante única';
    }

    /**
     * Obtiene todas las variantes activas indexadas por `id_variante`.
     *
     * @return array<int, array<string, mixed>>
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
     * Agrupa las variantes activas por producto: `[id_producto => [variantes]]`.
     *
     * @param array<int, array<string, mixed>>|null $variantes Listado pre-cargado opcional.
     *
     * @return array<int, list<array<string, mixed>>>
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
     * Lista las presentaciones disponibles para compra o venta, resolviendo su variante activa.
     * Se omiten las presentaciones cuya variante esté inactiva o no pueda determinarse.
     *
     * @return list<array<string, mixed>>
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
     * Resuelve la variante activa correspondiente a una presentación.
     *
     * @param array<string, mixed> $presentacion Registro de `presentacion_producto`.
     *
     * @return int|null ID de la variante o null si no está disponible.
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

    /**
     * Determina el ID de variante desde la presentación o por única variante del producto.
     */
    private function variantePara(array $presentacion, array $variantes, array $porProducto): ?int
    {
        if (!empty($presentacion['id_variante'])) {
            $id = (int) $presentacion['id_variante'];

            return isset($variantes[$id]) ? $id : null;
        }

        // Presentación general: solo aplica si el producto tiene una única variante activa
        $lista = $porProducto[(int) $presentacion['id_producto']] ?? [];

        return count($lista) === 1 ? (int) $lista[0]['id_variante'] : null;
    }

    /**
     * Calcula el stock actual consolidado de todas las variantes: `[id_variante => stock]`.
     *
     * @return array<int, float>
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
            $stock[$id] = $stock[$id] ?? 0.0;

            if (strtolower($fila['tipo_movimiento']) === 'entrada') {
                $stock[$id] += (float) $fila['total'];
            } elseif (strtolower($fila['tipo_movimiento']) === 'salida') {
                $stock[$id] -= (float) $fila['total'];
            }
        }

        return $stock;
    }

    /**
     * Calcula el stock actual disponible para una variante específica.
     *
     * @param int $idVariante Identificador de la variante.
     *
     * @return float Stock neto (entradas menos salidas).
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
