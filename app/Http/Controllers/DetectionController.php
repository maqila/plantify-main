<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class DetectionController extends Controller
{
    public function getUserPlants()
    {
        // Get the userId from the session
        $userId = session('userId');

        // Ensure the userId exists in the session
        if (!$userId) {
            return redirect()->route('login')->withErrors(['error' => 'Please login first.']);
        }

        // Make the API request to get the user's plant list
        try {
            $response = Http::timeout(60)->get("https://plantix.hexecode.site/plant/list/{$userId}");

            // Handle the successful response
            if ($response->successful()) {
                $plants = collect($response->json()['data'] ?? []);

                // Handle the case when there are no plants
                if ($plants->isEmpty()) {
                    return view('dashboard.detection.index', [
                        'plants' => [], // Empty plants list
                        'title' => 'Detection',
                        'message' => 'No plants detected yet. Start by adding your first plant!',
                    ]);
                }

                // Process the plant data
                $filteredPlants = $plants->groupBy('plant_id')->map(function ($group) {
                    return $group->sortByDesc('detection_date')->first();
                });

                // Sort the filtered plants by detection_date in descending order
                $sortedPlants = $filteredPlants->sortByDesc('detection_date')->values();

                // Paginate the collection (show 8 items per page)
                $paginatedPlants = $this->paginate($sortedPlants, 4);

                return view('dashboard.detection.index', [
                    'plants' => $paginatedPlants,
                    'title' => 'Detection',
                    'message' => null, // No message as there is data
                ]);
            }

            // Handle 404 or user with no data
            if ($response->status() === 404) {
                return view('dashboard.detection.index', [
                    'plants' => [],
                    'title' => 'Detection',
                    'message' => 'No plants detected yet. Start by adding your first plant!',
                ]);
            }
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Failed to fetch user plants: ' . $e->getMessage()]);
        }
    }


    /**
     * Paginate a collection manually.
     *
     * @param Collection $items
     * @param int $perPage
     * @param string $pageName
     * @return LengthAwarePaginator
     */
    protected function paginate(Collection $items, $perPage, $pageName = 'page')
    {
        $page = request()->input($pageName, 1);
        $total = $items->count();
        $results = $items->slice(($page - 1) * $perPage, $perPage)->values();

        return new LengthAwarePaginator($results, $total, $perPage, $page, [
            'path' => request()->url(),
            'query' => request()->query(),
        ]);
    }

    public function showHistory($plantId)
    {
        $userId = session('userId');
        if (!$userId) {
            return redirect()->route('login')->withErrors(['error' => 'Please login first.']);
        }

        // Fetch detection history from the external API
        $response = Http::get("https://plantix.hexecode.site/detection/history/{$plantId}");

        if ($response->successful()) {
            $historyData = collect($response->json()['data']);

            // Sort by detection_date in descending order and paginate the results
            $sortedHistory = $historyData->sortByDesc('detection_date')->values();
            $paginatedHistory = $this->paginate($sortedHistory, 4); // 5 items per page

            // Pass the paginated data to the view
            return view('dashboard.detection.history', [
                'history' => $paginatedHistory,
                'plantId' => $plantId,
                'title' => 'Detection History'
            ]);
        }

        return redirect()->back()->withErrors(['error' => 'Failed to fetch detection history.']);
    }

    public function createPlant(Request $request)
    {
        $userId = session('userId'); // Mengambil userId dari session

        // Validasi input data
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        // Kirim permintaan POST ke API eksternal
        $response = Http::asForm()->post('https://plantix.hexecode.site/plant/create', [
            'userId' => $userId,
            'nama' => $request->input('nama'),
        ]);

        // Jika permintaan berhasil
        if ($response->successful()) {
            $responseData = $response->json();

            // Akses 'id' di dalam array 'data'
            if (isset($responseData['data']['id'])) {
                $plantId = $responseData['data']['id'];

                return redirect()->route('plant.upload', ['plantId' => $plantId, 'title' => 'Detection']); // Pass plantId to the image upload route
            } else {
                return redirect()->back()->withErrors(['error' => 'ID tanaman tidak ditemukan dalam respons.']);
            }
        }

        // Jika permintaan gagal
        return redirect()->back()->withErrors(['error' => 'Gagal membuat tanaman.']);
    }

    public function uploadPlantImage(Request $request)
    {
        // Validate the image upload
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg', // validate image file
            'plantId' => 'required|integer',
        ]);

        $userId = $request->input('userId');
        $plantId = $request->input('plantId');

        // Ensure the file is correctly attached
        $imagePath = $request->file('image')->getRealPath();
        $imageName = $request->file('image')->getClientOriginalName();

        // Send the image to the API
        $response = Http::attach(
            'image',
            file_get_contents($imagePath),
            $imageName
        )->post('https://plantix.hexecode.site/detection/predict', [
            'userId' => $userId,
            'plantId' => $plantId,
        ]);

        // If the request is successful
        if ($response->successful()) {
            return redirect()->route('detection.history', ['plantId' => $plantId])->with([
                'success' => 'Image uploaded and prediction successful!',
                'title' => 'Detection'
            ]);
        }

        // If the request fails, redirect back with error message
        return redirect()->back()->withErrors(['error' => 'Failed to upload image for prediction.'])->with([
            'title' => 'Detection'
        ]);
    }

    public function showUploadPage($plantId)
    {
        // Return the view with plantId passed to the form
        return view('dashboard.detection.create', compact('plantId'));
    }

    public function predict(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg',
        ]);

        $userId = $request->input('userId');
        $plantId = $request->input('plantId');
        $imagePath = $request->file('image')->getRealPath();
        $imageName = $request->file('image')->getClientOriginalName();

        // Send image to the Predict API
        $response = Http::attach(
            'image',
            file_get_contents($imagePath),
            $imageName
        )->post('https://plantix.hexecode.site/detection/predict', [
            'userId' => $userId,
            'plantId' => $plantId,
        ]);

        // Handle the response
        if ($response->successful()) {
            return redirect()->route('detection.history', ['plantId' => $plantId])
                ->with('success', 'Image uploaded and prediction successful!');
        }

        // Handle failure
        return redirect()->back()->withErrors(['error' => 'Failed to upload image for prediction.']);
    }
}
