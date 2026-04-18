<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->count();
        
        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'totalAdmins' => $totalAdmins,
        ]);
    }

    public function tes()
    {
        return view('tes');
    }

    public function home()
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            return redirect()->route('dashboard');
        }
        
        $categories = Category::where('is_active', true)->get();
        return view('home_new', ['categories' => $categories]);
    }
}
