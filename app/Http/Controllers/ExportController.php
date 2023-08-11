<?php

namespace App\Http\Controllers;

use App\Exports\ContactsExport;
use App\Exports\SkeletonExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function export()
    {
        return (new ContactsExport)->download('contacts.xlsx');
    }

    public function skeleton()
    {
        return (new SkeletonExport)->download('skeleton.xlsx');
    }
}
