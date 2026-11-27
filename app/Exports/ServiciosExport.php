<?php

namespace App\Exports;

use App\Models\Servicio;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ServiciosExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize
{
    public function collection(): \Illuminate\Support\Collection
    {
        return Servicio::withCount('citas')->orderBy('nombre')->get();
    }

    public function headings(): array
    {
        return ['ID', 'Servicio', 'Precio ($)', 'Duración', 'Veces reservado'];
    }

    public function map($s): array
    {
        return [$s->id, $s->nombre, (float) $s->precio, $s->duracion, $s->citas_count];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0DA6F3']],
            ],
        ];
    }

    public function title(): string
    {
        return 'Servicios';
    }
}