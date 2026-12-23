<?php
namespace App\Exports;

use App\Invoice;
use App\Repository\QrcodeRepositoryInterface;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;

class QrcodeExport implements FromCollection, WithHeadings
{
    use Exportable;
    private $qrcodeRepository;

    function __construct(QrcodeRepositoryInterface $qrcodeRepository)
    {
        $this->qrcodeRepository = $qrcodeRepository;
    }

    public function headings(): array
    {
        return [
            '#',
            'code',
            'status',
            'date',
        ];
    }

    public function collection()
    {
        return  $this->qrcodeRepository->findByField('status', 1);
    }
}