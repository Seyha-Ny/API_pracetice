<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    //
    public function index()
    {
        // Raw SQL
        // $customers = DB::select("SELECT * FROM customers");
        // return view("customers.list", compact('customers'));

        // qury builder
        // $customers = DB::table("customers")->get();
        // return view("customers.list", compact('customers'));

        // Eloquent ORM
        $customers = Customer::all();
        return view("customers.list", compact('customers'));
    }
}
