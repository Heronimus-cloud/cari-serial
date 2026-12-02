<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SerialController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'min:2', 'max:60'],
        ]);

        $query = trim($validated['q'] ?? '');
        $results = [];
        $error = null;

        if ($query !== '') {
            try {
                $response = Http::acceptJson()
                    ->connectTimeout(5)
                    ->timeout(10)
                    ->get('https://api.tvmaze.com/search/shows', [
                        'q' => $query,
                    ]);

                if ($response->successful()) {
                    $results = $response->json();

                    if (!is_array($results)) {
                        $results = [];
                        $error = 'Format data API tidak sesuai.';
                    }
                } elseif ($response->status() === 429) {
                    $error = 'Batas akses API tercapai. Coba sebentar lagi.';
                } else {
                    $error = 'API belum dapat melayani permintaan ini.';
                }
            } catch (ConnectionException $e) {
                $error = 'Koneksi ke API gagal. Periksa internet Anda.';
            }
        }

        return view('serial.index', compact('query', 'results', 'error'));
    }

    public function show(string $id)
    {
        $show = null;
        $error = null;

        try {
            $response = Http::acceptJson()
                ->connectTimeout(5)
                ->timeout(10)
                ->get('https://api.tvmaze.com/shows/' . $id);

            if ($response->status() === 404) {
                abort(404, 'Serial tidak ditemukan.');
            }

            if ($response->successful()) {
                $show = $response->json();

                if (!is_array($show) || !isset($show['id'])) {
                    $show = null;
                    $error = 'Format data detail tidak sesuai.';
                }
            } elseif ($response->status() === 429) {
                $error = 'Batas akses API tercapai. Coba sebentar lagi.';
            } else {
                $error = 'Detail belum dapat dimuat dari API.';
            }
        } catch (ConnectionException $e) {
            $error = 'Koneksi ke API gagal. Periksa internet Anda.';
        }

        return view('serial.show', compact('show', 'error'));
    }
}
