<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\VendorImport;

class CoprasController extends Controller
{
    public function index()
    {
        // Kalau ada data dari Excel, pakai itu
        if (session()->has('excel_vendors')) {
            $vendors = session('excel_vendors');
        } else {
            // Default vendor
            $vendors = [
                [
                    'name' => 'Vendor A',
                    'biaya' => 7,
                    'kualitas' => 8,
                    'waktu' => 6,
                    'reputasi' => 9,
                    'complexity' => 1.0
                ],
                [
                    'name' => 'Vendor B',
                    'biaya' => 9,
                    'kualitas' => 5,
                    'waktu' => 8,
                    'reputasi' => 7,
                    'complexity' => 0.8
                ],
                [
                    'name' => 'Vendor C',
                    'biaya' => 6,
                    'kualitas' => 9,
                    'waktu' => 7,
                    'reputasi' => 8,
                    'complexity' => 1.2
                ],
            ];
        }

        $weights = [
            'biaya' => 0.4,
            'kualitas' => 0.3,
            'waktu' => 0.2,
            'reputasi' => 0.1
        ];

        return view('input', compact('vendors', 'weights'));
    }

    public function process(Request $request)
    {
        $vendors = $request->vendors;
        $weights = $request->weights;

        $results = [];

        foreach ($vendors as $vendor) {
            $basicScore =
                ($vendor['biaya'] * $weights['biaya']) +
                ($vendor['kualitas'] * $weights['kualitas']) +
                ($vendor['waktu'] * $weights['waktu']) +
                ($vendor['reputasi'] * $weights['reputasi']);

            $finalScore = $basicScore * $vendor['complexity'];

            $results[] = [
                'name' => $vendor['name'],
                'biaya' => $vendor['biaya'],
                'kualitas' => $vendor['kualitas'],
                'waktu' => $vendor['waktu'],
                'reputasi' => $vendor['reputasi'],
                'complexity' => $vendor['complexity'],
                'basic_score' => round($basicScore, 3),
                'final_score' => round($finalScore, 3),
            ];
        }

        // Sorting ranking (descending)
        usort($results, function ($a, $b) {
            return $b['final_score'] <=> $a['final_score'];
        });

        // Simpan ke session
        session([
            'results' => $results,
            'weights' => $weights
        ]);

        return redirect()->route('result');
    }

    public function result()
    {
        $results = session('results');
        $weights = session('weights');

        if (!$results) {
            return redirect()->route('input');
        }

        return view('result', compact('results', 'weights'));
    }

    public function processDetail()
    {
        $results = session('results');
        $weights = session('weights');

        if (!$results) {
            return redirect()->route('input');
        }

        return view('process', compact('results', 'weights'));
    }

    // ===============================
    // ======= IMPORT EXCEL ==========
    // ===============================

    public function importExcel(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls'
        ]);

        $data = Excel::toArray(new VendorImport, $request->file('excel_file'));

        // Ambil sheet pertama
        $rows = $data[0];

        $vendors = [];

        foreach ($rows as $row) {
            // Format header harus:
            // kode | nama_vendor | biaya | kualitas | waktu | reputasi | kompleksitas

            if (isset($row['nama_vendor'])) {
                $vendors[] = [
                    'name' => $row['nama_vendor'],
                    'biaya' => $row['biaya'],
                    'kualitas' => $row['kualitas'],
                    'waktu' => $row['waktu'],
                    'reputasi' => $row['reputasi'],
                    'complexity' => $row['kompleksitas'],
                ];
            }
        }

        // Simpan ke session
        session(['excel_vendors' => $vendors]);

        return redirect()->route('input')->with('success', 'Data Excel berhasil dimuat!');
    }
}
