<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\FootballMatch;
use App\Models\League;
use App\Models\Prediction;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommunityInteractionsTest extends TestCase
{
    use RefreshDatabase;

    private FootballMatch $match;

    protected function setUp(): void
    {
        parent::setUp();

        $league = League::create(['name' => 'Test League']);
        $home = Team::create([
            'league_id' => $league->id,
            'name' => 'Home Team',
            'code' => 'HOM',
        ]);
        $away = Team::create([
            'league_id' => $league->id,
            'name' => 'Away Team',
            'code' => 'AWA',
        ]);
        $this->match = FootballMatch::create([
            'league_id' => $league->id,
            'local_team_id' => $home->id,
            'away_team_id' => $away->id,
            'matchday' => 1,
            'status' => 'scheduled',
        ]);
    }

    public function test_matchday_cards_offer_voting_and_comment_access_to_guests(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Predicció 1X2')
            ->assertSee('Local')
            ->assertSee('Empate')
            ->assertSee('Visitant')
            ->assertSee('Inicia sessió')
            ->assertSee('Comentaris (0)')
            ->assertSee(route('matches.show', $this->match).'#comments');
    }

    public function test_authenticated_user_can_update_prediction_and_publish_comment(): void
    {
        $user = User::create([
            'name' => 'Supporter',
            'email' => 'supporter@example.test',
            'password' => 'password',
        ]);
        $this->actingAs($user);

        $this->post(route('predictions.store', $this->match), ['choice' => 'X'])
            ->assertRedirect();
        $this->post(route('predictions.store', $this->match), ['choice' => '2'])
            ->assertRedirect();

        $this->assertSame(1, Prediction::where('user_id', $user->id)->where('match_id', $this->match->id)->count());
        $this->assertDatabaseHas('predictions', [
            'user_id' => $user->id,
            'match_id' => $this->match->id,
            'choice' => '2',
        ]);
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('La teva predicció:')
            ->assertSee('class="is-selected"', false);

        $this->post(route('comments.store', $this->match), ['content' => 'Gran partit!'])
            ->assertRedirect(route('matches.show', $this->match).'#comments');

        $this->assertDatabaseHas('comments', [
            'user_id' => $user->id,
            'match_id' => $this->match->id,
            'content' => 'Gran partit!',
        ]);
        $this->get(route('matches.show', $this->match))
            ->assertOk()
            ->assertSee('Gran partit!')
            ->assertSee('Supporter');
        $this->assertSame(1, Comment::where('match_id', $this->match->id)->count());
    }

    public function test_user_can_register_login_and_logout_without_assigning_admin_privileges(): void
    {
        $this->get(route('register'))->assertOk();
        $this->post(route('register.store'), [
            'name' => 'New Supporter',
            'email' => 'new@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'is_admin' => true,
        ])->assertRedirect(route('home'));

        $user = User::where('email', 'new@example.test')->firstOrFail();
        $this->assertFalse($user->is_admin);
        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        $this->get(route('login'))->assertOk();
        $this->post(route('login.store'), [
            'email' => 'new@example.test',
            'password' => 'password123',
        ])->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }
}
