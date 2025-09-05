<?php

namespace App\Http\Controllers\Exports;

use App\Http\Controllers\Controller;
use App\Exports\MembersExport;
use Maatwebsite\Excel\Facades\Excel;

class UserExportController extends Controller
{
    public function membersXlsx()
    {
        $fileName = 'members_' . now()->format('dmY_His') . '.xlsx';
        return Excel::download(new MembersExport, $fileName);
    }
}
