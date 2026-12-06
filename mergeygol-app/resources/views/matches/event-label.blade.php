{{ $event->minute_label ?? $event->minute }}'
@if($event->type === 'goal')
    @if($event->is_penalty)
        <span class="event-penalty-icon" role="img" aria-label="Penalti">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M3 20V4h18v16M3 20h18M7 20V8h10v12"></path>
                <circle cx="12" cy="15" r="1.5"></circle>
            </svg>
        </span>
    @else
        <span class="event-goal-icon" role="img" aria-label="Gol">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="9"></circle>
                <path d="m12 7 3 2v4l-3 2-3-2V9l3-2Zm0 0V3m3 6 4-1m-4 5 2 4m-5-2-2 4m-1-8-4-1"></path>
            </svg>
        </span>
    @endif
    @if($event->is_own_goal || str_contains($event->description ?? '', 'gol en pròpia porteria'))
        autogol ({{ $event->player?->name ?? 'Jugador no indicat' }})
    @else
        ({{ $event->player?->name ?? 'Jugador no indicat' }})
        @if($event->relatedPlayer)
            - <span class="event-assist-icon" role="img" aria-label="Assistència">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6 3h5l1 7 3 3 5 1 2 4H4v-3l2-3V3Z"></path>
                    <path d="M4 18h18M14 13l2-2m-5-1 2-2"></path>
                </svg>
            </span>
            ({{ $event->relatedPlayer->name }})
        @endif
    @endif
@elseif($event->type === 'penalty_missed')
    <span class="event-penalty-icon event-penalty-missed" role="img" aria-label="Penalti fallado">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M3 20V4h18v16M3 20h18M7 20V8h10v12"></path>
            <circle cx="12" cy="15" r="1.5"></circle>
        </svg>
    </span>
    ({{ $event->player?->name ?? 'Jugador no indicat' }})
@elseif($event->type === 'substitution')
    <span class="event-substitution-in" role="img" aria-label="Jugador entra">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 19V5m-6 6 6-6 6 6"></path>
        </svg>
    </span>
    ({{ $event->player?->name ?? 'Jugador no indicat' }})
    <span class="event-substitution-out" role="img" aria-label="Jugador surt">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 5v14m6-6-6 6-6-6"></path>
        </svg>
    </span>
    ({{ $event->relatedPlayer?->name ?? 'Jugador no indicat' }})
@elseif($event->type === 'yellow_card')
    - <span class="event-card-icon event-card-yellow" role="img" aria-label="Targeta groga"></span> ({{ $event->player?->name ?? 'Jugador no indicat' }})
@elseif($event->type === 'red_card')
    - <span class="event-card-icon event-card-red" role="img" aria-label="Targeta vermella"></span>{{ str_contains($event->description ?? '', 'Segona groga') ? ' (segona groga)' : '' }} ({{ $event->player?->name ?? 'Jugador no indicat' }})
@endif
- {{ $event->team->name }}
