<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index', [
            'residents' => [],
            'generated' => false
        ]);
    }

    public function generate(Request $request)
    {
        $query = DB::table('residents');

        if ($request->gender) {
            $query->where('gender', $request->gender);
        }

        if ($request->age_group) {
            $today = now();

            if ($request->age_group === 'children') {
                $query->where('birth_date', '>=', $today->copy()->subYears(12));
            } elseif ($request->age_group === 'adults') {
                $query->whereBetween('birth_date', [
                    $today->copy()->subYears(59),
                    $today->copy()->subYears(13),
                ]);
            } elseif ($request->age_group === 'seniors') {
                $query->where('birth_date', '<=', $today->copy()->subYears(60));
            }
        }

        $residents = $query->get();

        // Store filtered results and filters in session
        session()->put('filtered_residents', $residents);
        session()->put('filters', [
            'gender' => $request->gender,
            'age_group' => $request->age_group
        ]);

        return view('reports.index', [
            'residents' => $residents,
            'generated' => true
        ]);
    }

    public function download(Request $request)
    {
        // Get the filtered residents from session
        $residents = session()->get('filtered_residents', DB::table('residents')->get());
        $filters = session()->get('filters', []);
        
        $data = [
            'residents' => $residents,
            'generated' => true,
            'filters' => $filters
        ];

        $pdf = Pdf::loadView('reports.pdf', $data);
        return $pdf->download('barangay-report-' . now()->format('Y-m-d') . '.pdf');
    }
}