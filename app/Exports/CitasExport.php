<?php

namespace App\Exports;

use App\Models\Cita;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CitasExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize
{
    public function __construct(private ?string $desde = null, private ?string $hasta = null)
    {
    }

    /** Consulta compartida con el PDF */
    public static function consulta(?string $desde, ?string $hasta)
    {
        $q = Cita::with(['usuario', 'servicios'])->orderBy('fecha')->orderBy('hora');

        if ($desde) { $q->whereDate('fecha', '>=', $desde); }
        if ($hasta) { $q->whereDate('fecha', '<=', $hasta); }

        return $q;
    }

    public function collection(): \Illuminate\Support\Collection
    {
        return self::consulta($this->desde, $this->hasta)->get();
    }

    public function headings(): array
    {
        return ['ID', 'Fecha', 'Hora', 'Cliente', 'Email', 'Servicios', 'Total ($)'];
    }

    public function map($cita): array
    {
        return [
            $cita->id,
            Carbon::parse($cita->fecha)->format('d/m/Y'),
            substr($cita->hora, 0, 5),
            $cita->usuario->name ?? '—',
            $cita->usuario->email ?? '',
            $cita->servicios->pluck('nombre')->implode(', '),
            (float) $cita->servicios->sum('precio'),
        ];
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
        return 'Citas';
    }
}