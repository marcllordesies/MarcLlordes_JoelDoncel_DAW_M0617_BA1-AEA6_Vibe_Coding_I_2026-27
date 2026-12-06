@extends('layouts.app')

@section('content')
    @php
        $statusLabels = [
            'finished' => 'Finalitzat',
            'live' => 'En joc',
            'scheduled' => 'No iniciat',
        ];
        $statusLabel = $statusLabels[$match->status] ?? 'No iniciat';
    @endphp
    <h1 class="match-detail-score">
        <span class="match-detail-team match-detail-home">
            @if($match->localTeam->logo_url)
                <img src="{{ $match->localTeam->logo_url }}" alt="Escut del {{ $match->localTeam->name }}" decoding="async">
            @endif
            {{ $match->localTeam->name }}
        </span>
        <span class="match-detail-result">
            {{ $match->status === 'scheduled' ? '-' : $match->local_goals }}
            -
            {{ $match->status === 'scheduled' ? '-' : $match->away_goals }}
        </span>
        <span class="match-detail-team match-detail-away">
            {{ $match->awayTeam->name }}
            @if($match->awayTeam->logo_url)
                <img src="{{ $match->awayTeam->logo_url }}" alt="Escut del {{ $match->awayTeam->name }}" decoding="async">
            @endif
        </span>
    </h1>
    <p class="match-summary">{{ $match->league->name }} · Jornada {{ $match->matchday }} · {{ $statusLabel }}</p>

    @if($match->statistics)
        @php
            $statLabels = [
                'foulsCommitted' => 'Faltes comeses',
                'yellowCards' => 'Targetes grogues',
                'redCards' => 'Targetes vermelles',
                'offsides' => 'Fora de joc',
                'wonCorners' => 'Córners',
                'saves' => 'Aturades',
                'possessionPct' => 'Possessió',
                'totalShots' => 'Xuts totals',
                'shotsOnTarget' => 'Xuts a porta',
                'shotPct' => 'Precisió de xut',
                'penaltyKickGoals' => 'Penals convertits',
                'penaltyKickShots' => 'Penals llançats',
                'accuratePasses' => 'Passades encertades',
                'totalPasses' => 'Passades totals',
                'passPct' => 'Precisió de passades',
                'accurateCrosses' => 'Centres encertats',
                'totalCrosses' => 'Centres totals',
                'crossPct' => 'Precisió de centres',
                'totalLongBalls' => 'Passades llargues',
                'accurateLongBalls' => 'Passades llargues encertades',
                'longballPct' => 'Precisió de passades llargues',
                'blockedShots' => 'Xuts bloquejats',
                'effectiveTackles' => 'Entrades guanyades',
                'totalTackles' => 'Entrades totals',
                'tacklePct' => 'Èxit en entrades',
                'interceptions' => 'Intercepcions',
                'effectiveClearance' => 'Rebuigs encertats',
                'totalClearance' => 'Rebuigs totals',
            ];
        @endphp
        <section class="statistics match-statistics">
            <h2>Estadístiques del partit</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Estadística</th>
                            <th>{{ $match->localTeam->name }}</th>
                            <th>{{ $match->awayTeam->name }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($match->statistics as $stat)
                            <tr>
                                <td>{{ $statLabels[$stat['key']] ?? $stat['key'] }}</td>
                                <td>{{ $stat['home'] }}</td>
                                <td>{{ $stat['away'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    <section class="content-panel prediction-panel">
        <h2>Predicció 1X2</h2>
        @php
            $predictionOptions = ['1' => 'Local', 'X' => 'Empate', '2' => 'Visitant'];
        @endphp
        @auth
            @if($userPrediction)
                <p class="prediction-current">La teva predicció actual: <strong>{{ $predictionOptions[$userPrediction] }}</strong>. La pots canviar.</p>
            @endif
            <form class="prediction-actions" method="POST" action="{{ route('predictions.store', $match) }}">
                @csrf
                @foreach($predictionOptions as $choice => $label)
                    <button
                        class="{{ (string) $userPrediction === (string) $choice ? 'is-selected' : '' }}"
                        type="submit"
                        name="choice"
                        value="{{ $choice }}"
                        aria-pressed="{{ (string) $userPrediction === (string) $choice ? 'true' : 'false' }}"
                    >{{ $label }}</button>
                @endforeach
            </form>
        @else
            <p>Per votar, <a href="{{ route('login') }}">inicia sessió</a> o <a href="{{ route('register') }}">registra't</a>.</p>
        @endauth

        <div class="prediction-results" aria-label="Percentatge de prediccions">
            @foreach($predictionOptions as $choice => $label)
                <span>{{ $label }} <strong>{{ $predictionPercentages[$choice] }}%</strong></span>
            @endforeach
            <span class="prediction-vote-count">{{ $match->predictions->count() }} vots</span>
        </div>
    </section>

    <div class="match-lineup-layout">
        <section class="lineup-panel">
            <h2>Alineació</h2>
            @if(count($lineups) === 2)
                <div class="lineup-team-labels">
                    @foreach($lineups as $lineup)
                        <div class="lineup-team-label {{ $loop->last ? 'lineup-team-label-away' : '' }}">
                            <strong>{{ $lineup['team']->name }}</strong>
                            <small>{{ $lineup['formation'] }}</small>
                        </div>
                    @endforeach
                </div>
                <div class="lineup-pitch" role="group" aria-label="Alineacions al camp">
                    <div class="lineup-pitch-markings" aria-hidden="true">
                        <span class="lineup-center-circle"></span>
                        <span class="lineup-penalty-area lineup-penalty-area-home"></span>
                        <span class="lineup-penalty-area lineup-penalty-area-away"></span>
                        <span class="lineup-goal-area lineup-goal-area-home"></span>
                        <span class="lineup-goal-area lineup-goal-area-away"></span>
                    </div>
                    @foreach($lineups as $side => $lineup)
                        @foreach($lineup['players'] as $player)
                            <span
                                class="lineup-player lineup-player-{{ $side }}"
                                style="left:{{ $player['left'] }}%;top:{{ $player['top'] }}%;"
                                role="img"
                                aria-label="{{ $player['name'] }}{{ !empty($player['role']) ? ', '.$player['role'] : '' }}{{ $player['shirt_number'] ? ', dorsal '.$player['shirt_number'] : '' }}"
                                title="{{ !empty($player['role']) ? $player['role'].': ' : '' }}{{ $player['name'] }}"
                            >
                                <span class="lineup-player-number">{{ $player['shirt_number'] }}</span>
                                <span class="lineup-player-name">{{ $player['nickname'] ?? $player['name'] }}</span>
                            </span>
                        @endforeach
                    @endforeach
                </div>
                <div class="lineup-benches">
                    @foreach($lineups as $lineup)
                        <div class="lineup-bench">
                            <h3>Suplents · {{ $lineup['team']->name }}</h3>
                            @if($lineup['coach'])
                                <p class="lineup-coach"><strong>Entrenador:</strong> {{ $lineup['coach'] }}</p>
                            @endif
                            <ul>
                                @forelse($lineup['substitutes'] as $substitute)
                                    <li>
                                        @if($substitute['shirt_number'])
                                            <span class="lineup-bench-number">{{ $substitute['shirt_number'] }}</span>
                                        @endif
                                        {{ $substitute['name'] }}
                                    </li>
                                @empty
                                    <li>Sense suplents disponibles.</li>
                                @endforelse
                            </ul>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="lineup-unavailable">Alineacions pendents de publicació.</p>
            @endif
        </section>

        <section class="timeline-panel">
            <h2>Timeline</h2>
            <ul>
                @forelse($match->events as $event)
                    <li>@include('matches.event-label', ['event' => $event])</li>
                @empty
                    <li>Sense esdeveniments.</li>
                @endforelse
            </ul>
        </section>
    </div>

    <section class="content-panel comments-panel" id="comments">
        <div class="comments-heading">
            <div>
                <h2>Comentaris</h2>
                <p>{{ $match->comments->count() }} comentaris del partit</p>
            </div>
        </div>
        @auth
            <form class="comment-form" method="POST" action="{{ route('comments.store', $match) }}">
                @csrf
                <label for="comment-content">Comparteix la teva opinió</label>
                <textarea
                    class="comments-input"
                    id="comment-content"
                    name="content"
                    rows="3"
                    minlength="2"
                    maxlength="500"
                    placeholder="Escriu un comentari sobre el partit..."
                    required
                >{{ old('content') }}</textarea>
                @error('content')
                    <p class="form-error">{{ $message }}</p>
                @enderror
                <div class="comment-form-footer">
                    <small>Màxim 500 caràcters.</small>
                    <button type="submit">Publica el comentari</button>
                </div>
            </form>
        @else
            <p class="comment-login">
                Per participar, <a href="{{ route('login') }}">inicia sessió</a> o <a href="{{ route('register') }}">registra't</a>.
            </p>
        @endauth

        <ul class="comment-list">
            @forelse($match->comments as $comment)
                <li class="comment-item">
                    <div class="comment-item-heading">
                        <strong>{{ $comment->user->name }}</strong>
                        <time datetime="{{ $comment->created_at->toIso8601String() }}">{{ $comment->created_at->diffForHumans() }}</time>
                    </div>
                    <p>{{ $comment->content }}</p>
                </li>
            @empty
                <li class="comment-empty">Encara no hi ha comentaris. Sigues el primer a compartir la teva opinió.</li>
            @endforelse
        </ul>
    </section>

    @auth
        @if(auth()->user()->is_admin)
            <section class="content-panel admin-panel">
                <h2>Admin: afegir esdeveniment</h2>
                <form class="admin-event-form" method="POST" action="{{ route('admin.matches.events.store', $match) }}">
                    @csrf
                    <select name="team_id" id="event-team" data-local-team="{{ $match->localTeam->id }}" data-away-team="{{ $match->awayTeam->id }}" required>
                        <option value="">Equip implicat</option>
                        <option value="{{ $match->localTeam->id }}">{{ $match->localTeam->name }}</option>
                        <option value="{{ $match->awayTeam->id }}">{{ $match->awayTeam->name }}</option>
                    </select>
                    <select name="player_id" id="event-player" required>
                        <option value="">Jugador</option>
                        @foreach($match->localTeam->players as $player)
                            <option value="{{ $player->id }}" data-team="{{ $match->localTeam->id }}">{{ $player->name }} ({{ $match->localTeam->name }})</option>
                        @endforeach
                        @foreach($match->awayTeam->players as $player)
                            <option value="{{ $player->id }}" data-team="{{ $match->awayTeam->id }}">{{ $player->name }} ({{ $match->awayTeam->name }})</option>
                        @endforeach
                    </select>
                    <div id="goal-options" style="display:grid; gap:8px;">
                        <label><input type="checkbox" name="is_penalty" value="1"> Gol de penalti</label>
                        <label><input type="checkbox" name="is_own_goal" id="is-own-goal" value="1"> Autogol (l’equip seleccionat rep el gol)</label>
                        <select name="related_player_id" id="event-assist">
                            <option value="">Sense assistència</option>
                            @foreach($match->localTeam->players as $player)
                                <option value="{{ $player->id }}" data-team="{{ $match->localTeam->id }}">{{ $player->name }} ({{ $match->localTeam->name }})</option>
                            @endforeach
                            @foreach($match->awayTeam->players as $player)
                                <option value="{{ $player->id }}" data-team="{{ $match->awayTeam->id }}">{{ $player->name }} ({{ $match->awayTeam->name }})</option>
                            @endforeach
                        </select>
                    </div>
                    <input type="number" name="minute" min="1" max="130" placeholder="Minut" required>
                    <select name="type" id="event-type" required>
                        <option value="goal">Gol</option>
                        <option value="penalty_missed">Penal fallat</option>
                        <option value="yellow_card">Targeta groga</option>
                        <option value="red_card">Targeta vermella</option>
                    </select>
                    <button type="submit">Registrar</button>
                </form>
            </section>
        @endif
    @endauth
    @auth
        @if(auth()->user()->is_admin)
            <script>
                const eventTeam = document.getElementById('event-team');
                const eventPlayer = document.getElementById('event-player');
                const eventAssist = document.getElementById('event-assist');
                const eventType = document.getElementById('event-type');
                const ownGoal = document.getElementById('is-own-goal');
                const goalOptions = document.getElementById('goal-options');

                function updateEventForm() {
                    const isGoal = eventType.value === 'goal';
                    const teamId = eventTeam.value;
                    const playerTeamId = !teamId
                        ? ''
                        : ownGoal.checked
                        ? (teamId === eventTeam.dataset.localTeam ? eventTeam.dataset.awayTeam : eventTeam.dataset.localTeam)
                        : teamId;

                    goalOptions.style.display = isGoal ? 'grid' : 'none';
                    eventPlayer.querySelectorAll('option[data-team]').forEach((option) => {
                        option.hidden = option.dataset.team !== playerTeamId;
                    });
                    eventAssist.querySelectorAll('option[data-team]').forEach((option) => {
                        option.hidden = option.dataset.team !== teamId;
                    });
                    eventAssist.disabled = !isGoal || ownGoal.checked;

                    if (eventPlayer.selectedOptions[0]?.hidden) eventPlayer.value = '';
                    if (eventAssist.disabled || eventAssist.selectedOptions[0]?.hidden) eventAssist.value = '';
                }

                eventTeam.addEventListener('change', updateEventForm);
                eventType.addEventListener('change', () => {
                    if (eventType.value !== 'goal') {
                        ownGoal.checked = false;
                        document.querySelector('[name="is_penalty"]').checked = false;
                    }
                    updateEventForm();
                });
                ownGoal.addEventListener('change', updateEventForm);
                updateEventForm();
            </script>
        @endif
    @endauth
@endsection
