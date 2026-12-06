<?php

namespace App\Http\Controllers;

use App\Models\FootballMatch;
use App\Models\Team;
use Illuminate\View\View;
use RuntimeException;

class MatchController extends Controller
{
    public function show(FootballMatch $match): View
    {
        $match->load([
            'league',
            'localTeam.players',
            'awayTeam.players',
            'events.team',
            'events.player',
            'events.relatedPlayer',
            'comments.user',
            'predictions',
        ]);

        $totals = [
            '1' => $match->predictions->where('choice', '1')->count(),
            'X' => $match->predictions->where('choice', 'X')->count(),
            '2' => $match->predictions->where('choice', '2')->count(),
        ];

        $votes = max(array_sum($totals), 1);

        $percentages = [
            '1' => round(($totals['1'] / $votes) * 100),
            'X' => round(($totals['X'] / $votes) * 100),
            '2' => round(($totals['2'] / $votes) * 100),
        ];
        $userPrediction = auth()->check()
            ? $match->predictions->firstWhere('user_id', auth()->id())?->choice
            : null;
        $lineupData = $match->lineups ?? [];
        $lineups = array_filter([
            'home' => $this->prepareLineup($lineupData['home'] ?? null, $match->localTeam, true),
            'away' => $this->prepareLineup($lineupData['away'] ?? null, $match->awayTeam, false),
        ]);

        return view('matches.show', [
            'match' => $match,
            'lineups' => $lineups,
            'predictionPercentages' => $percentages,
            'userPrediction' => $userPrediction,
        ]);
    }

    private function prepareLineup(?array $lineup, Team $team, bool $isHome): ?array
    {
        $starters = $lineup['starters'] ?? [];
        if (count($starters) !== 11) {
            return null;
        }

        $formation = preg_replace('/\D/', '', (string) ($lineup['formation'] ?? ''));
        $formationLines = $formation === '' ? [] : array_map('intval', str_split($formation));
        if (array_sum($formationLines) !== 10 || count($formationLines) < 2) {
            $formationLines = [4, 4, 2];
        }

        $roleCount = count(array_filter(
            $starters,
            fn (array $player): bool => is_string($player['role'] ?? null) && trim($player['role']) !== ''
        ));
        if ($roleCount !== 0 && $roleCount !== count($starters)) {
            throw new RuntimeException('A lineup must either have roles for all starters or none.');
        }

        if ($roleCount === count($starters)) {
            $goalkeepers = array_values(array_filter(
                $starters,
                fn (array $player): bool => ($player['role'] ?? null) === 'Goalkeeper'
            ));
            if (count($goalkeepers) !== 1) {
                throw new RuntimeException('A role-based lineup must contain exactly one goalkeeper.');
            }

            foreach ($starters as $player) {
                if (! is_numeric($player['formation_place'] ?? null)) {
                    throw new RuntimeException('Every role-based starter must have a formation place.');
                }
            }

            $players = [
                array_merge($goalkeepers[0], [
                    'left' => $isHome ? 6 : 94,
                    'top' => 50,
                ]),
            ];

            $rows = $this->groupLineupByRole($starters, $formationLines, $formation);
            foreach ($rows as $lineIndex => $linePlayers) {
                $lineX = (int) round(18 + ($lineIndex * (24 / max(count($formationLines) - 1, 1))));
                if (! $isHome) {
                    $lineX = 100 - $lineX;
                }

                foreach ($linePlayers as $player) {
                    $players[] = array_merge($player, [
                        'left' => $lineX,
                        'top' => $this->lineupPlayerTop($player['role'], $formation, $isHome),
                    ]);
                }
            }
        } else {
            usort($starters, fn (array $first, array $second): int => (int) ($first['position'] ?? 0) <=> (int) ($second['position'] ?? 0));
            $players = [
                array_merge($starters[0], [
                    'left' => $isHome ? 6 : 94,
                    'top' => 50,
                ]),
            ];
            $fieldPlayers = array_slice($starters, 1);
            $playerOffset = 0;
            foreach ($formationLines as $lineIndex => $playersInLine) {
                $lineX = 18 + ($lineIndex * (24 / max(count($formationLines) - 1, 1)));
                if (! $isHome) {
                    $lineX = 100 - $lineX;
                }

                $linePlayers = array_slice($fieldPlayers, $playerOffset, $playersInLine);
                foreach ($linePlayers as $index => $player) {
                    $players[] = array_merge($player, [
                        'left' => $lineX,
                        'top' => 10 + (80 * ($index + 1) / ($playersInLine + 1)),
                    ]);
                }
                $playerOffset += $playersInLine;
            }
        }

        return [
            'team' => $team,
            'formation' => implode('-', $formationLines),
            'coach' => $lineup['coach'] ?? null,
            'players' => $players,
            'substitutes' => $lineup['substitutes'] ?? [],
        ];
    }

    private function groupLineupByRole(array $starters, array $formationLines, string $formation): array
    {
        $lineCount = count($formationLines);
        if (! in_array($lineCount, [3, 4], true)) {
            throw new RuntimeException('Role-based lineups support three- or four-line formations.');
        }

        $rows = array_fill(0, $lineCount, []);
        $fieldPlayers = array_values(array_filter(
            $starters,
            fn (array $player): bool => ($player['role'] ?? null) !== 'Goalkeeper'
        ));

        if ($lineCount === 3) {
            foreach ($fieldPlayers as $player) {
                $role = $player['role'];
                if ($this->isDefenderRole($role)) {
                    $rows[0][] = $player;
                } elseif ($this->isForwardRole($role)) {
                    $rows[2][] = $player;
                } elseif (str_contains($role, 'Midfielder') || $role === 'Sweeper') {
                    $rows[1][] = $player;
                } else {
                    throw new RuntimeException("Unsupported lineup role: {$role}");
                }
            }
        } else {
            $deepMidfielders = [];
            $ordinaryMidfielders = [];
            $attackingMidfielders = [];
            $penultimateForwards = [];
            $forwards = [];

            foreach ($fieldPlayers as $player) {
                $role = $player['role'];
                if ($this->isDefenderRole($role)) {
                    $rows[0][] = $player;
                } elseif (in_array($role, ['Defensive Midfielder', 'Sweeper'], true)) {
                    $deepMidfielders[] = $player;
                } elseif (
                    $role === 'Rear Center Forward'
                    || ($formation === '3421' && in_array($role, ['Center Left Forward', 'Center Right Forward'], true))
                ) {
                    $penultimateForwards[] = $player;
                } elseif (str_starts_with($role, 'Attacking Midfielder')) {
                    $attackingMidfielders[] = $player;
                } elseif ($this->isForwardRole($role)) {
                    $forwards[] = $player;
                } elseif (str_contains($role, 'Midfielder')) {
                    $ordinaryMidfielders[] = $player;
                } else {
                    throw new RuntimeException("Unsupported lineup role: {$role}");
                }
            }

            $rows[1] = $deepMidfielders;
            $rows[2] = array_merge($attackingMidfielders, $penultimateForwards);
            $rows[3] = $forwards;
            if (count($rows[1]) === $formationLines[1]) {
                $rows[2] = array_merge($rows[2], $ordinaryMidfielders);
            } else {
                $rows[1] = array_merge($rows[1], $ordinaryMidfielders);
            }
        }

        foreach ($rows as $index => $players) {
            if (count($players) !== $formationLines[$index]) {
                throw new RuntimeException(sprintf(
                    'Lineup roles do not match the %s formation: line %d has %d players, expected %d.',
                    implode('-', $formationLines),
                    $index + 1,
                    count($players),
                    $formationLines[$index]
                ));
            }

            usort(
                $rows[$index],
                fn (array $first, array $second): int => (int) $first['formation_place'] <=> (int) $second['formation_place']
            );
        }

        return $rows;
    }

    private function isDefenderRole(string $role): bool
    {
        return str_contains($role, 'Defender') || str_ends_with($role, 'Back');
    }

    private function isForwardRole(string $role): bool
    {
        return str_contains($role, 'Forward');
    }

    private function lineupPlayerTop(string $role, string $formation, bool $isHome): int
    {
        $direction = str_contains($role, 'Left') ? -1 : (str_contains($role, 'Right') ? 1 : 0);
        if ($direction === 0) {
            return 50;
        }

        if (
            in_array($role, ['Left Back', 'Right Back', 'Left Forward', 'Right Forward'], true)
            || str_starts_with($role, 'Attacking Midfielder')
        ) {
            $offset = 38;
        } elseif (in_array($role, ['Left Midfielder', 'Right Midfielder'], true)) {
            $offset = $formation === '4231' ? 18 : 38;
        } elseif (
            str_contains($role, 'Defender')
            || str_contains($role, 'Midfielder')
            || str_contains($role, 'Forward')
        ) {
            $offset = 16;
        } else {
            throw new RuntimeException("Unsupported lineup role: {$role}");
        }

        return (int) (50 + ($direction * $offset * ($isHome ? 1 : -1)));
    }
}
