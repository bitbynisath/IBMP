<?php

namespace App\Http\Controllers;
use App\DataTables\BudgetRequestDataTable;
use Illuminate\Http\Request;

class BudgetRequestController extends Controller
{
    public function index(BudgetRequestDataTable $dataTable)
    {
        $dataTable->html();

        return view('finance.budget-requests.index', compact('dataTable'));
    }
}
