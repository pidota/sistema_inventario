<?php

declare(strict_types=1);

namespace App\Actions\Inventario;

use Illuminate\Support\Collection;

final class ExportarReporteInventarioExcelAction
{
    /**
     * @param  array<string, mixed>  $reporte
     */
    public function reporteProducto(array $reporte): string
    {
        $filas = $reporte['filas'] ?? collect();
        $titulo = (string) ($reporte['titulo'] ?? 'Productos');
        $resumen = $reporte['resumen'] ?? [];

        $xml = $this->cabecera($titulo);

        $xml .= $this->fila(['Total unidades', (string) ($resumen['total'] ?? 0)], 'SubTitle');
        $xml .= $this->fila(['Valor referencial', '$'.number_format((float) ($resumen['valor_total'] ?? 0), 0, ',', '.')], 'Data');
        $xml .= $this->fila(['Depreciación acumulada', '$'.number_format((float) ($resumen['depreciacion_total'] ?? 0), 0, ',', '.')], 'Data');
        $xml .= '<Row><Cell/></Row>';

        $columnas = ['ID', 'Nombre', 'Descripción', 'Identificador', 'Serie', 'Categoría', 'Marca', 'Estado', 'F. ingreso', 'F. adquisición', 'Folio', 'Factura OC', 'N° Orden', 'Departamento', 'Oficina', 'Precio', 'Depreciación'];
        $xml .= $this->fila($columnas, 'Header');

        foreach ($filas as $f) {
            $xml .= $this->fila([
                (string) $f['id'], (string) $f['nombre'], (string) $f['descripcion'], (string) $f['identificador'], (string) $f['numero_serie'],
                (string) $f['categoria'], (string) $f['marca'], (string) $f['estado'],
                (string) $f['fecha_ingreso'], (string) $f['fecha_adquisicion'], (string) $f['folio'],
                (string) $f['numero_factura_oc'], (string) $f['numero_orden'],
                (string) $f['departamento'], (string) $f['oficina'],
                (float) $f['precio_compra'] > 0 ? number_format((float) $f['precio_compra'], 0, ',', '.') : '—',
                isset($f['depreciacion_acumulada']) ? number_format((float) $f['depreciacion_acumulada'], 0, ',', '.') : '—',
            ], 'Data');
        }

        return $xml.'</Table></Worksheet></Workbook>';
    }

    private function cabecera(string $titulo): string
    {
        return '<?xml version="1.0" encoding="UTF-8"?>
<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">
<Styles>
<Style ss:ID="Header"><Font ss:Bold="1" ss:Color="#FFFFFF"/><Interior ss:Color="#1E3A8A" ss:Pattern="Solid"/></Style>
<Style ss:ID="SubTitle"><Font ss:Bold="1"/><Interior ss:Color="#E0E7FF" ss:Pattern="Solid"/></Style>
<Style ss:ID="Data"><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/></Borders></Style>
</Styles>
<Worksheet ss:Name="Reporte"><Table>
<Row><Cell ss:StyleID="SubTitle" ss:MergeAcross="16"><Data ss:Type="String">'.htmlspecialchars(mb_strtoupper($titulo), ENT_XML1).'</Data></Cell></Row>
<Row><Cell/></Row>';
    }

    /** @param array<int, string> $valores */
    private function fila(array $valores, string $estilo): string
    {
        $xml = '<Row>';
        foreach ($valores as $v) {
            $xml .= '<Cell ss:StyleID="'.$estilo.'"><Data ss:Type="String">'.htmlspecialchars($v, ENT_XML1).'</Data></Cell>';
        }

        return $xml.'</Row>';
    }
}
