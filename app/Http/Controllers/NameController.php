<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class NameController extends Controller
{
    public function index(Request $request)
    {
        $needle = $request->get('needle');
        $pageToken = $request->get('pageToken');

        $query = [];

        if ($needle) {
            $query['search'] = $needle;
        }

        if ($pageToken) {
            $query['pageToken'] = $pageToken;
        }

        $response = Http::api()->get('/names', $query);

        if ($response->failed()) {
            return view('names.index', [
                'entities' => [],
                'nextPageToken' => null,
                'needle' => $needle,
                'error' => 'Hiba történt a lekérdezéskor. Hibakód: ' . $response->status(),
            ]);
        }

        return view('names.index', [
            'entities' => $this->getNames($response),
            'nextPageToken' => $this->getNextPageToken($response),
            'needle' => $needle,
        ]);
    }

    public function show($name)
    {
        $encodedName = rawurlencode($name);

        $response = Http::api()->get("/names/$encodedName", ['fields' => '*']);

        if ($response->failed()) {
            return redirect()
                ->route('names.index')
                ->with('error', 'A név nem található.');
        }

        $namedaysResponse = Http::api()->get("/namedays/$encodedName");
        $statsResponse = Http::api()->get('/stats', ['name' => $name]);

        return view('names.show', [
            'entity' => $this->getName($response),
            'namedays' => $this->getNamedays($namedaysResponse),
            'stats' => $this->getStats($statsResponse),
        ]);
    }

    private function getNames($response)
    {
        $body = json_decode($response->body(), false);
        return $body->data ?? [];
    }

    private function getNextPageToken($response)
    {
        $body = json_decode($response->body(), false);
        return $body->nextPageToken ?? null;
    }

    private function getName($response)
    {
        return json_decode($response->body(), false);
    }

    private function getNamedays($response)
    {
        if ($response->failed()) {
            return [];
        }

        $body = json_decode($response->body(), false);
        return $body->dates ?? [];
    }

    private function getStats($response)
    {
        if ($response->failed()) {
            return [];
        }

        $body = json_decode($response->body(), false);
        return $body->data ?? [];
    }
}
