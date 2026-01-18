<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
class PhotosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $page = (int) $request->get('page', 1);
        $params = [
        'client_id' => config('app.unsplash_id.UNSPLASH_ACCESS_KEY'),
        'page'      => $page,
        'per_page'  => 3,
        ];
        $endpoint = 'https://api.unsplash.com/';

        if ($page < 1) {
            abort(404);
        }
        $search = trim($request->query('search', ''));

        if ($search !== '') {
            $response = Http::get(
            $endpoint . 'search/photos',
            array_merge($params, ['query' => $search])
            );

            $data = $response->json();
            $lastPage = $data['total_pages'] ?? 1;

            if ($page > $lastPage) {
                abort(404);
            }
            $items = collect($data['results'] ?? []);
        }
        else {
            $paramsRandom = array_merge($params, [
            'count' => 6 
            ]);

            $response = Http::get($endpoint . 'photos/random', $paramsRandom);        
            $items = collect($response->json());
        }
    $items = $items->map(fn ($item) => [
    'id'  => $item['id'],
    'url' => $item['urls']['regular'] ?? null,
    ]);

    return view('welcome', compact('items','page', 'search'));
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $response = Http::GET("https://api.unsplash.com/photos/{$id}", [
            'client_id' => config('app.unsplash_id.UNSPLASH_ACCESS_KEY')]);

        $item = $response->json();
        $url = $item['urls']['raw'];
        return view('show', [
            'url' => $url
        ]);
    }
}
