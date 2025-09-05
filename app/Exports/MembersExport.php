<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MembersExport implements FromQuery, WithHeadings, WithMapping
{
    public function query()
    {
        return User::query()->where('role', 'member')->orderBy('name');
    }

    public function headings(): array
    {
        return ['Ime', 'Email', 'Učlanjen'];
    }

    public function map($user): array
    {
        return [
            $user->name,
            $user->email,
            optional($user->created_at)->format('d-M-Y'),
        ];
    }
}
