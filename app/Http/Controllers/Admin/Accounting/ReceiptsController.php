<?php

namespace App\Http\Controllers\Admin\Accounting;

use App\Http\Controllers\Controller;

class ReceiptsController extends Controller
{
    public function index()
    {
        return view('admin.accounting.receipts.index');
    }
}