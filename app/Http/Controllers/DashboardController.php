<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = session('userId'); // Ensure userId is stored in the session

        $response = Http::timeout(60)->get("https://plantix.hexecode.site/detection/userDetections/{$userId}");

        if ($response->successful()) {
            $data = collect($response->json()['data'] ?? []);

            $uniquePlantCount = $data->pluck('plant_id')->unique()->count();
            $totalDetections = $data->count();

            $categoryCounts = $data->groupBy('category')->map->count();
            $monthlyActivity = $data->groupBy(function ($item) {
                return \Carbon\Carbon::parse($item['detection_date'])->format('M Y');
            })->map->count();

            $recentMonthDetection = $data->filter(function ($item) {
                return \Carbon\Carbon::parse($item['detection_date'])->isSameMonth(now());
            })->count();

            $nonHealthyDetections = $data->where('category', '!=', 'Healthy')->count();

            return view('dashboard.main.index', [
                'title' => 'Dashboard',
                'plantCount' => $uniquePlantCount,
                'detectionCount' => $totalDetections,
                'categoryCounts' => $categoryCounts,
                'monthlyActivity' => $monthlyActivity,
                'recentMonthDetection' => $recentMonthDetection,
                'nonHealthyDetections' => $nonHealthyDetections
            ]);
        }

        // Handle API failure
        return view('dashboard.main.index', [
            'title' => 'Dashboard',
            'plantCount' => 0,
            'detectionCount' => 0,
            'categoryCounts' => collect(),
            'monthlyActivity' => collect(),
            'recentMonthDetection' => 0,
            'nonHealthyDetections' => 0
        ])->with('error', 'Failed to fetch data.');
    }
}
