<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Inventory;

class DashboardController extends Controller
{
    public function index()
    {
        $studentCount = Student::count();
        $teacherCount = Teacher::count();
        $inventoryCount = Inventory::count();

        return view('dashboard', compact('studentCount', 'teacherCount', 'inventoryCount'));
    }
}
