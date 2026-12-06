<?php

namespace Tests\Feature;

use App\Models\League;
use App\Models\Team;
use Database\Seeders\LaLigaDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaLigaPlayerStatsSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_applies_official_current_player_totals_and_consolidates_aliases(): void
    {
        $league = League::create(['name' => 'LaLiga EA SPORTS 2026/27']);
        $fixtures = json_decode(
            file_get_contents(database_path('seeders/data/laliga_2026_27.json')),
            true,
            512,
            JSON_THROW_ON_ERROR
        );
        $teamCodes = collect($fixtures)
            ->flatMap(fn (array $fixture): array => [$fixture['home_code'], $fixture['away_code']])
            ->unique();

        foreach ($teamCodes as $teamCode) {
            Team::create([
                'league_id' => $league->id,
                'name' => $teamCode,
                'code' => $teamCode,
            ]);
        }

        $this->seed(LaLigaDataSeeder::class);

        $barcelona = Team::where('league_id', $league->id)->where('code', 'BAR')->firstOrFail();
        $this->assertDatabaseHas('players', [
            'team_id' => $barcelona->id,
            'name' => 'Raphinha',
            'goals' => 21,
            'assists' => 3,
            'yellow_cards' => 1,
            'red_cards' => 0,
        ]);
        $this->assertDatabaseHas('players', [
            'team_id' => $barcelona->id,
            'name' => 'Raphael Dias Belloli',
            'goals' => 0,
            'assists' => 0,
            'yellow_cards' => 0,
            'red_cards' => 0,
        ]);
        $this->assertDatabaseHas('players', [
            'team_id' => $barcelona->id,
            'name' => 'Lamine Yamal',
            'goals' => 12,
            'assists' => 11,
            'yellow_cards' => 4,
            'red_cards' => 0,
        ]);
        $this->assertDatabaseHas('players', [
            'team_id' => $barcelona->id,
            'name' => 'Lamine Yamal Nasraoui Ebana',
            'goals' => 0,
            'assists' => 0,
            'yellow_cards' => 0,
            'red_cards' => 0,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder([
                '<td><strong>Raphinha</strong></td>',
                '<td><strong>Mbappé</strong></td>',
                '<td><strong>Zabiri</strong></td>',
                '<td><strong>Lamine Yamal</strong></td>',
                '<td><strong>Budimir</strong></td>',
                '<td><strong>Roberto</strong></td>',
                '<td><strong>Fermin</strong></td>',
                '<td><strong>Camello</strong></td>',
                '<td><strong>Aubameyang</strong></td>',
                '<td><strong>Lucas Boyé</strong></td>',
            ], false);
    }
}
