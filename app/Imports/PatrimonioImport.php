<?php

namespace App\Imports;

use App\Models\Patrimonio;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PatrimonioImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        if (empty($row['codigo_patrimonial'])) {
            return null;
        }
        return new Patrimonio([
            'codigo_patrimonial' => $row['codigo_patrimonial'],
            'codigo_barra' => $row['codigo_barra'] ?? null,
            'descripcion' => $row['descripcion'] ?? null,
            'nombre_sede' => $row['nombre_sede'] ?? null,
            'nombre_depend' => $row['nombre_depend'] ?? null,
            'usuario' => $row['usuario'] ?? null,
            'ubicac_fisica' => $row['ubicac_fisica'] ?? null,
            'fecha_alta' => $row['fecha_alta'] ?? null,
            'marca' => $row['marca'] ?? null,
            'modelo' => $row['modelo'] ?? null,
            'nro_serie' => $row['nro_serie'] ?? null,
            'observaciones' => $row['observaciones'] ?? null
        ]);
    }

    public function chunkSize(): int
    {
        return 100;
    }

    public function batchSize(): int
    {
        return 50;
    }
}
