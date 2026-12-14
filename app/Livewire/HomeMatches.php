<?php

namespace App\Livewire;

use App\Models\Game;
use Livewire\Component;
use Livewire\WithPagination;

class HomeMatches extends Component
{
    use WithPagination;

    private const PER_PAGE = 10;

    public function render()
    {
        $upcomingMatches = Game::with([
            'homeApplication.team',
            'awayApplication.team',
            'stage.tournament',
            'venue',
            'broadcasts',
        ])
            ->where('scheduled_time', '>=', now())
            ->whereNotNull('scheduled_time')
            ->whereIn('status', ['scheduled', 'live'])
            ->orderBy('scheduled_time')
            ->paginate(self::PER_PAGE, ['*'], 'upcoming_page')
            ->through(function ($game) {
                return [
                    'team1_name' => $game->homeApplication->team->name ?? 'TBA',
                    'team2_name' => $game->awayApplication->team->name ?? 'TBA',
                    'date' => $game->scheduled_time->format('d.m.Y'),
                    'time' => $game->scheduled_time->format('H:i'),
                    'location' => $game->venue ? ($game->venue->name . ($game->venue->address ? ', ' . $game->venue->address : '')) : 'Не указано',
                    'tournament' => $game->stage->tournament->name ?? 'Турнир',
                    'gender' => $game->stage->tournament->gender ?? null,
                    'broadcast' => $game->broadcasts->firstWhere('status', 'live') ?? $game->broadcasts->firstWhere('status', 'scheduled'),
                ];
            });

        $pastMatches = Game::with([
            'homeApplication.team',
            'awayApplication.team',
            'stage.tournament',
            'sets',
            'venue',
        ])
            ->where('scheduled_time', '<', now())
            ->where('status', 'completed')
            ->whereNotNull('home_score')
            ->whereNotNull('away_score')
            ->orderBy('scheduled_time', 'desc')
            ->paginate(self::PER_PAGE, ['*'], 'past_page')
            ->through(function ($game) {
                $winner = $game->home_score > $game->away_score ? 'team1' : 'team2';

                $setsString = $game->sets->map(function ($set) {
                    return $set->home_score . ':' . $set->away_score;
                })->implode(', ');

                return [
                    'team1_name' => $game->homeApplication->team->name ?? 'TBA',
                    'team2_name' => $game->awayApplication->team->name ?? 'TBA',
                    'score' => $game->home_score . ':' . $game->away_score,
                    'date' => $game->scheduled_time->format('d.m.Y'),
                    'time' => $game->scheduled_time->format('H:i'),
                    'sets' => $setsString ? 'Сеты: ' . $setsString : 'Сеты не указаны',
                    'winner' => $winner,
                    'location' => $game->venue ? ($game->venue->name . ($game->venue->address ? ', ' . $game->venue->address : '')) : 'Не указано',
                    'tournament' => $game->stage->tournament->name ?? 'Турнир',
                    'gender' => $game->stage->tournament->gender ?? null,
                ];
            });

        return view('livewire.home-matches', compact('upcomingMatches', 'pastMatches'));
    }
}
