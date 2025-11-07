<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Customer;
use App\Models\Order;

class AdminController extends Controller
{
    public function index()
    {
        // Query jumlah admin
        $adminCount = Customer::where('role', 'Admin')->get()->count();

        // Query jumlah pelanggan
        $customerCount = Customer::where('role', 'User')->get()->count();

        // Query jumlah pesanan
        $orderCount = Order::all()->count();

        // Query Notifikasi
        $notif = DB::table('orders as o')
            ->join('customers as c', 'c.customer_id', '=', 'o.customer_id')
            ->whereIn('o.status', ['Menunggu Penawaran', 'Negosiasi'])
            ->orderBy('o.order_date', 'DESC')
            ->get();

        // Data kirim ke view
        return view('dashboard.admin.index', compact('adminCount','customerCount','orderCount', 'notif'));
    }
}
