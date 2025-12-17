<?php

namespace App\Exports;

use App\Models\Application;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ApplicationsExport implements FromCollection, WithMapping, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Application::with(['user', 'job'])->get();
    }

    /**
     * Map each application row for export.
     */
    public function map($application): array
    {
        return [
            $application->id,
            $application->user->name ?? 'N/A',
            $application->user->email ?? 'N/A',
            $application->job->title ?? 'N/A',
            $application->job->company ?? 'N/A',
            $application->status,
            $application->created_at->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Define header columns for the exported file.
     */
    public function headings(): array
    {
        return [
            'ID',
            'Nama Pelamar',
            'Email Pelamar',
            'Judul Lowongan',
            'Perusahaan',
            'Status',
            'Tanggal Dibuat',
        ];
    }
}
