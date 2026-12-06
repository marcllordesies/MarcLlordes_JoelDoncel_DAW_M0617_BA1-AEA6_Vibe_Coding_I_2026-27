<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FootballMatch;
use App\Models\MatchEvent;
use App\Models\Player;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MatchEventController extends Controller
{
    public function store(Request $request, FootballMatch $match): RedirectResponse
    {
        $eventTeamId = $request->input('team_id');
        $isOwnGoal = $request->input('type') === 'goal' && $request->boolean('is_own_goal');
        $playerTeamId = (int) $eventTeamId === (int) $match->local_team_id
            ? $match->local_team_id
            : $match->away_team_id;
        if ($isOwnGoal) {
            $playerTeamId = (int) $playerTeamId === (int) $match->local_team_id
                ? $match->away_team_id
                : $match->local_team_id;
        }

        $data = $request->validate([
            'team_id' => ['required', Rule::in([$match->local_team_id, $match->away_team_id])],
            'player_id' => [
                'required',
                Rule::exists('players', 'id')->where('team_id', $playerTeamId),
            ],
            'related_player_id' => [
                'exclude_unless:type,goal',
                'exclude_if:is_own_goal,1',
                'nullable',
                'different:player_id',
                Rule::exists('players', 'id')->where('team_id', $request->input('team_id')),
            ],
            'type' => ['required', Rule::in(['goal', 'penalty_missed', 'yellow_card', 'red_card'])],
            'is_penalty' => ['exclude_unless:type,goal', 'nullable', 'boolean'],
            'is_own_goal' => ['exclude_unless:type,goal', 'nullable', 'boolean'],
            'minute' => ['required', 'integer', 'min:1', 'max:130'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        MatchEvent::create([
            'match_id' => $match->id,
            'team_id' => $data['team_id'],
            'player_id' => $data['player_id'],
            'related_player_id' => $data['related_player_id'] ?? null,
            'type' => $data['type'],
            'is_penalty' => $data['type'] === 'penalty_missed' || ($data['is_penalty'] ?? false),
            'is_own_goal' => $data['is_own_goal'] ?? false,
            'minute' => $data['minute'],
            'minute_label' => (string) $data['minute'],
            'description' => $data['description'] ?? null,
        ]);

        if ($data['type'] === 'goal') {
            if ((int) $data['team_id'] === (int) $match->local_team_id) {
                $match->increment('local_goals');
            } elseif ((int) $data['team_id'] === (int) $match->away_team_id) {
                $match->increment('away_goals');
            }

            if (empty($data['is_own_goal'])) {
                Player::whereKey($data['player_id'])->increment('goals');
            }
            if (! empty($data['related_player_id']) && empty($data['is_own_goal'])) {
                Player::whereKey($data['related_player_id'])->increment('assists');
            }
        } elseif ($data['type'] === 'yellow_card') {
            Player::whereKey($data['player_id'])->increment('yellow_cards');
        } elseif ($data['type'] === 'red_card') {
            Player::whereKey($data['player_id'])->increment('red_cards');
        }

        return back()->with('status', 'Esdeveniment registrat.');
    }
}
