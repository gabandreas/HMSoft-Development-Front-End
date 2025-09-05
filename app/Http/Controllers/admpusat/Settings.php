<?php

namespace App\Http\Controllers\admpusat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Settings extends Controller
{
    public function index()
    {
        return view('adm-faskes/settings/setting_poli');
    }
}
