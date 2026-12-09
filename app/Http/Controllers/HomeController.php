<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;
use App\Models\Employee;

class HomeController extends Controller
{
    function index()
    {
        $pageTitle = 'Home';

        return view('home', ['pageTitle' => $pageTitle]);
    }
    public function chartData()
    {
        $positions = Position::withCount('employees')->get();

        $ageGroups = [
            '20–29' => Employee::whereBetween('age', [20, 29])->count(),
            '30–39' => Employee::whereBetween('age', [30, 39])->count(),
            '40–50' => Employee::whereBetween('age', [40, 50])->count(),
        ];

        return response()->json([
            'labels' => $positions->pluck('name'),
            'counts' => $positions->pluck('employees_count'),
            'ageLabels' => array_keys($ageGroups),
            'ageCounts' => array_values($ageGroups),
        ]);
    }
}