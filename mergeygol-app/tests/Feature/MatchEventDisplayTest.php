<?php

namespace Tests\Feature;

use App\Models\FootballMatch;
use App\Models\League;
use App\Models\MatchEvent;
use App\Models\Player;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MatchEventDisplayTest extends TestCase
{
    use RefreshDatabase;

    private FootballMatch $match;

    private Team $home;

    private Team $away;

    private Player $homePlayer;

    private Player $homeAssistant;

    private Player $awayPlayer;

    protected function setUp(): void
    {
        parent::setUp();

        $league = League::create(['name' => 'Test League']);
        $this->home = Team::create([
            'league_id' => $league->id,
            'name' => 'Home Team',
            'code' => 'ALA',
        ]);
        $this->away = Team::create([
            'league_id' => $league->id,
            'name' => 'Away Team',
            'code' => 'GET',
        ]);
        $this->homePlayer = Player::create(['team_id' => $this->home->id, 'name' => 'Home Player']);
        $this->homeAssistant = Player::create(['team_id' => $this->home->id, 'name' => 'Home Assistant']);
        $this->awayPlayer = Player::create(['team_id' => $this->away->id, 'name' => 'Away Player']);
        $this->match = FootballMatch::create([
            'league_id' => $league->id,
            'local_team_id' => $this->home->id,
            'away_team_id' => $this->away->id,
            'matchday' => 1,
            'status' => 'finished',
            'local_goals' => 0,
            'away_goals' => 0,
        ]);
    }

    public function test_admin_can_record_a_penalty_and_an_own_goal_with_correct_scorer(): void
    {
        $this->actingAs(User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
            'is_admin' => true,
        ]));

        $this->post(route('admin.matches.events.store', $this->match), [
            'team_id' => $this->home->id,
            'player_id' => $this->homePlayer->id,
            'type' => 'goal',
            'minute' => 12,
            'is_penalty' => '1',
        ])->assertRedirect();

        $this->post(route('admin.matches.events.store', $this->match), [
            'team_id' => $this->home->id,
            'player_id' => $this->homePlayer->id,
            'related_player_id' => $this->homeAssistant->id,
            'type' => 'goal',
            'minute' => 25,
        ])->assertRedirect();

        $this->post(route('admin.matches.events.store', $this->match), [
            'team_id' => $this->home->id,
            'player_id' => $this->awayPlayer->id,
            'type' => 'goal',
            'minute' => 40,
            'is_own_goal' => '1',
        ])->assertRedirect();

        $this->post(route('admin.matches.events.store', $this->match), [
            'team_id' => $this->away->id,
            'player_id' => $this->awayPlayer->id,
            'type' => 'penalty_missed',
            'minute' => 55,
        ])->assertRedirect();

        $this->assertDatabaseHas('matches', [
            'id' => $this->match->id,
            'local_goals' => 3,
            'away_goals' => 0,
        ]);
        $this->assertDatabaseHas('events', [
            'match_id' => $this->match->id,
            'minute' => 12,
            'is_penalty' => true,
            'is_own_goal' => false,
        ]);
        $this->assertDatabaseHas('events', [
            'match_id' => $this->match->id,
            'player_id' => $this->awayPlayer->id,
            'is_own_goal' => true,
        ]);
        $this->assertDatabaseHas('events', [
            'match_id' => $this->match->id,
            'type' => 'penalty_missed',
            'is_penalty' => true,
        ]);
        $this->assertDatabaseHas('players', ['id' => $this->awayPlayer->id, 'goals' => 0]);

        $matchResponse = $this->get(route('matches.show', $this->match));
        $matchResponse
            ->assertOk()
            ->assertSee('event-goal-icon', false)
            ->assertSee('event-assist-icon', false)
            ->assertSee('event-penalty-icon', false)
            ->assertSee('event-penalty-missed', false)
            ->assertDontSee('{P}')
            ->assertDontSee('gol (Home Player)')
            ->assertDontSee('asistencia (Home Assistant)')
            ->assertSee('Home Player')
            ->assertSee('Home Assistant')
            ->assertSee('Away Player')
            ->assertSee('autogol (Away Player)')
            ->assertSee('src="https://cdn.jsdelivr.net/gh/luukhopman/football-logos@master/logos/Spain%20-%20LaLiga/Deportivo%20Alav%C3%A9s.png"', false)
            ->assertSee('src="https://cdn.jsdelivr.net/gh/luukhopman/football-logos@master/logos/Spain%20-%20LaLiga/Getafe%20CF.png"', false);
        $this->assertSame(2, substr_count($matchResponse->getContent(), 'class="event-goal-icon"'));
        $this->assertSame(1, substr_count($matchResponse->getContent(), 'class="event-penalty-icon"'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('event-goal-icon', false)
            ->assertSee('event-assist-icon', false)
            ->assertSee('event-penalty-missed', false)
            ->assertDontSee('{P}');
    }

    public function test_matchday_score_displays_each_team_logo_on_its_side(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('src="https://cdn.jsdelivr.net/gh/luukhopman/football-logos@master/logos/Spain%20-%20LaLiga/Deportivo%20Alav%C3%A9s.png"', false)
            ->assertSee('src="https://cdn.jsdelivr.net/gh/luukhopman/football-logos@master/logos/Spain%20-%20LaLiga/Getafe%20CF.png"', false)
            ->assertSee('alt="Escut del Home Team"', false)
            ->assertSee('alt="Escut del Away Team"', false);
    }

    public function test_standings_displays_each_team_logo_between_position_and_name(): void
    {
        $response = $this->get(route('home'))
            ->assertOk()
            ->assertSee('class="standings-team"', false)
            ->assertSee('alt="Escut del Home Team"', false)
            ->assertSee('alt="Escut del Away Team"', false);

        $response->assertSeeInOrder([
            '<td>1</td>',
            '<td>',
            'class="standings-team"',
            'alt="Escut del Home Team"',
            '<strong>Home Team</strong>',
        ], false);
    }

    public function test_match_detail_shows_lineups_bench_coaches_and_substitutions(): void
    {
        $makeStarters = static function (string $prefix): array {
            $players = [];
            for ($position = 1; $position <= 11; $position++) {
                $players[] = [
                    'name' => "{$prefix} {$position}",
                    'nickname' => "P{$position}",
                    'shirt_number' => $position,
                    'position' => $position,
                ];
            }

            return $players;
        };

        $this->match->update([
            'statistics' => [
                ['key' => 'possessionPct', 'home' => '56.2%', 'away' => '43.8%'],
                ['key' => 'totalShots', 'home' => '23', 'away' => '15'],
            ],
            'lineups' => [
                'home' => [
                    'formation' => '433',
                    'coach' => 'Home Coach',
                    'starters' => $makeStarters('Home Starter'),
                    'substitutes' => [
                        ['name' => 'Home Substitute', 'nickname' => 'H.Sub', 'shirt_number' => 12, 'position' => 12],
                    ],
                ],
                'away' => [
                    'formation' => '442',
                    'coach' => 'Away Coach',
                    'starters' => $makeStarters('Away Starter'),
                    'substitutes' => [
                        ['name' => 'Away Substitute', 'nickname' => 'A.Sub', 'shirt_number' => 13, 'position' => 12],
                    ],
                ],
            ],
        ]);
        MatchEvent::create([
            'match_id' => $this->match->id,
            'team_id' => $this->home->id,
            'player_id' => $this->homePlayer->id,
            'related_player_id' => $this->homeAssistant->id,
            'type' => 'substitution',
            'minute' => 70,
            'minute_label' => '70',
        ]);

        $response = $this->get(route('matches.show', $this->match))
            ->assertOk()
            ->assertSee('lineup-pitch', false)
            ->assertSee('lineup-player-home', false)
            ->assertSee('lineup-player-away', false)
            ->assertSee('Home Starter 1')
            ->assertSee('Away Starter 1')
            ->assertSee('4-3-3')
            ->assertSee('4-4-2')
            ->assertSee('Estadístiques del partit')
            ->assertSee('Possessió')
            ->assertSee('56.2%')
            ->assertSee('Xuts totals')
            ->assertSee('23')
            ->assertSee('15')
            ->assertSee('event-substitution-in', false)
            ->assertSee('event-substitution-out', false)
            ->assertSee('Home Player')
            ->assertSee('Home Assistant');

        $response->assertSeeInOrder([
            'Entrenador:</strong> Home Coach',
            'Home Substitute',
            'Entrenador:</strong> Away Coach',
            'Away Substitute',
        ], false);
    }

    public function test_match_lineup_uses_player_roles_and_mirrors_away_wide_positions(): void
    {
        $makeStarters = static function (string $prefix, array $roles): array {
            $players = [];
            for ($position = 1; $position <= 11; $position++) {
                $players[] = [
                    'name' => "{$prefix} {$position}",
                    'nickname' => "P{$position}",
                    'shirt_number' => $position,
                    'position' => $position,
                    'role' => $roles[$position],
                    'formation_place' => $position,
                ];
            }

            return $players;
        };

        $this->match->update([
            'lineups' => [
                'home' => [
                    'formation' => '4231',
                    'starters' => $makeStarters('Home Starter', [
                        1 => 'Goalkeeper',
                        2 => 'Attacking Midfielder Left',
                        3 => 'Forward',
                        4 => 'Right Back',
                        5 => 'Left Back',
                        6 => 'Center Right Defender',
                        7 => 'Center Left Defender',
                        8 => 'Left Midfielder',
                        9 => 'Right Midfielder',
                        10 => 'Attacking Midfielder',
                        11 => 'Attacking Midfielder Right',
                    ]),
                ],
                'away' => [
                    'formation' => '442',
                    'starters' => $makeStarters('Away Starter', [
                        1 => 'Goalkeeper',
                        2 => 'Left Back',
                        3 => 'Right Back',
                        4 => 'Center Left Defender',
                        5 => 'Center Right Defender',
                        6 => 'Center Left Midfielder',
                        7 => 'Center Right Midfielder',
                        8 => 'Left Midfielder',
                        9 => 'Right Midfielder',
                        10 => 'Center Left Forward',
                        11 => 'Center Right Forward',
                    ]),
                ],
            ],
        ]);

        $content = $this->get(route('matches.show', $this->match))
            ->assertOk()
            ->getContent();

        foreach ([
            'style="left:34%;top:12%;"',
            'aria-label="Home Starter 2, Attacking Midfielder Left, dorsal 2"',
            'title="Attacking Midfielder Left: Home Starter 2"',
            'style="left:18%;top:88%;"',
            'aria-label="Home Starter 4, Right Back, dorsal 4"',
            'title="Right Back: Home Starter 4"',
            'style="left:70%;top:12%;"',
            'aria-label="Away Starter 9, Right Midfielder, dorsal 9"',
            'title="Right Midfielder: Away Starter 9"',
        ] as $expectedMarkup) {
            $this->assertStringContainsString($expectedMarkup, $content);
        }
    }

    public function test_match_timeline_displays_accessible_yellow_and_red_card_icons(): void
    {
        MatchEvent::create([
            'match_id' => $this->match->id,
            'team_id' => $this->home->id,
            'player_id' => $this->homePlayer->id,
            'type' => 'yellow_card',
            'minute' => 20,
        ]);
        MatchEvent::create([
            'match_id' => $this->match->id,
            'team_id' => $this->away->id,
            'player_id' => $this->awayPlayer->id,
            'type' => 'red_card',
            'minute' => 80,
        ]);

        $this->get(route('matches.show', $this->match))
            ->assertOk()
            ->assertSee('event-card-yellow', false)
            ->assertSee('event-card-red', false)
            ->assertSee('Home Player')
            ->assertSee('Away Player')
            ->assertDontSee('targeta groga (Home Player)')
            ->assertDontSee('targeta vermella (Away Player)')
            ->assertSee('aria-label="Targeta groga"', false)
            ->assertSee('aria-label="Targeta vermella"', false);
    }
}
