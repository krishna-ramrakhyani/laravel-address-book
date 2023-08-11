<?php

namespace App\Http\Controllers;

use App\Exports\ValidationFailureExport;
use App\Imports\ContactsImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class ImportController extends Controller
{
    public function import(Request $request)
    {
        $import = new ContactsImport();
        $import->import($request->file('excel')->getPathname());

        return (new ValidationFailureExport($import->failures()))->download('failures.xlsx');
    }
}
