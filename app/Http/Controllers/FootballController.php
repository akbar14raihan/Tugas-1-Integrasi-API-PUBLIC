<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class FootballController extends Controller
{
    // Halaman Utama & Klasemen
    public function index(Request $request)
    {
        $league = $request->query('league', 'PL');

        $responseStandings = Http::withHeaders(['X-Auth-Token' => env('FOOTBALL_API_KEY')])
                            ->get(env('FOOTBALL_API_URL') . "/competitions/$league/standings");

        $responseMatches = Http::withHeaders(['X-Auth-Token' => env('FOOTBALL_API_KEY')])
                            ->get(env('FOOTBALL_API_URL') . "/competitions/$league/matches", [
                                'status' => 'FINISHED',
                                'limit' => 50
                            ]);

        $dataStandings = $responseStandings->json();
        $dataMatches = $responseMatches->json();
        
        if (isset($dataStandings['standings'])) {
            $standings = $dataStandings['standings'][0]['table'];
            $competitionName = $dataStandings['competition']['name'];
            $matches = collect($dataMatches['matches'] ?? []);

            foreach ($standings as &$team) {
                $teamId = $team['team']['id'];
                $lastMatch = $matches->filter(function ($match) use ($teamId) {
                    return $match['homeTeam']['id'] == $teamId || $match['awayTeam']['id'] == $teamId;
                })->last();
                $team['last_match'] = $lastMatch;
            }

            return view('football', compact('standings', 'competitionName', 'league'));
        }

        return "Gagal mengambil data. Coba refresh (API Limit).";
    }

    // Fitur Autocomplete Cepat (Hanya mencari di liga aktif)
    public function autocomplete(Request $request)
    {
        $query = $request->get('query');
        $league = $request->get('league', 'PL'); // Mengambil liga aktif

        if (!$query) return '';

        try {
            $response = Http::withHeaders(['X-Auth-Token' => env('FOOTBALL_API_KEY')])
                            ->timeout(3)
                            ->get(env('FOOTBALL_API_URL') . "/competitions/$league/teams");
            
            if ($response->successful()) {
                $teams = $response->json()['teams'] ?? [];
                $results = [];

                foreach ($teams as $team) {
                    if (stripos($team['name'], $query) !== false) {
                        $results[] = [
                            'id' => $team['id'],
                            'name' => $team['name'],
                            'crest' => $team['crest']
                        ];
                    }
                }

                $uniqueResults = collect($results)->take(5);

                $output = '';
                if ($uniqueResults->count() > 0) {
                    foreach ($uniqueResults as $row) {
                        $output .= '<a href="'.url('/team/'.$row['id']).'" class="list-group-item list-group-item-action d-flex align-items-center border-0 py-3">
                                        <img src="'.$row['crest'].'" width="25" class="me-3">
                                        <span class="fw-bold">'.$row['name'].'</span>
                                    </a>';
                    }
                    return $output;
                }
            }
        } catch (\Exception $e) {
            return '';
        }

        return '<div class="list-group-item border-0 py-3 small text-muted">Klub tidak ditemukan di liga ini</div>';
    }

    // Fitur Search Global (Mencari di semua liga top)
    public function search(Request $request)
    {
        $query = $request->input('query');
        $leagues = ['PL', 'PD', 'SA', 'BL1', 'FL1'];

        foreach ($leagues as $l) {
            $response = Http::withHeaders(['X-Auth-Token' => env('FOOTBALL_API_KEY')])
                            ->get(env('FOOTBALL_API_URL') . "/competitions/$l/teams");
            
            $teams = $response->json()['teams'] ?? [];
            foreach ($teams as $team) {
                if (stripos($team['name'], $query) !== false) {
                    return redirect('/team/' . $team['id']);
                }
            }
        }
        return redirect('/?league=PL')->with('error', 'Klub tidak ditemukan!');
    }

    // Detail Klub & 5 Laga Terakhir
    public function showTeam($id)
    {
        $responseTeam = Http::withHeaders(['X-Auth-Token' => env('FOOTBALL_API_KEY')])
                            ->get(env('FOOTBALL_API_URL') . '/teams/' . $id);

        $responseMatches = Http::withHeaders(['X-Auth-Token' => env('FOOTBALL_API_KEY')])
                                ->get(env('FOOTBALL_API_URL') . '/teams/' . $id . '/matches', [
                                    'status' => 'FINISHED',
                                    'limit' => 5
                                ]);

        $team = $responseTeam->json();
        $matches = $responseMatches->json()['matches'] ?? [];
        return view('team_detail', compact('team', 'matches'));
    }
}