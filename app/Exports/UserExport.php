<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class UserExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    private $rowNumber = 0;

    public function collection()
    {
        
        return User::orderBy('role', 'asc')->get();
    }

    public function headings(): array
    {

        return ['No', 'Nama', 'Email', 'Role', 'Tanggal Bergabung'];
    }

    public function map ($user): array
    {
        return [
            ++$this->rowNumber,
            $user->name,
            $user->email,
            $user->role,
            Carbon::parse($user->created_at)->format('d-m-Y'),
        ];
    }
}
