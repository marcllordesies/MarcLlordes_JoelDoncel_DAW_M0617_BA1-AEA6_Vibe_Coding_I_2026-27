<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    use HasFactory;

    private const BADGE_FILES = [
        'ALA' => 'Deportivo Alavés.png',
        'ATH' => 'Athletic Bilbao.png',
        'ATM' => 'Atlético de Madrid.png',
        'BAR' => 'FC Barcelona.png',
        'BET' => 'Real Betis Balompié.png',
        'CEL' => 'Celta de Vigo.png',
        'DEP' => 'Deportivo A Coruña.png',
        'ELC' => 'Elche CF.png',
        'ESP' => 'RCD Espanyol Barcelona.png',
        'GET' => 'Getafe CF.png',
        'LEV' => 'Levante UD.png',
        'MGA' => 'Málaga CF.png',
        'OSA' => 'CA Osasuna.png',
        'RAC' => 'Racing Santander.png',
        'RAY' => 'Rayo Vallecano.png',
        'RMA' => 'Real Madrid.png',
        'RSO' => 'Real Sociedad.png',
        'SEV' => 'Sevilla FC.png',
        'VAL' => 'Valencia CF.png',
        'VIL' => 'Villarreal CF.png',
    ];

    protected $fillable = [
        'league_id',
        'name',
        'code',
        'stadium',
        'logo_url',
    ];

    protected function logoUrl(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value): ?string => $value
                ?: (isset(self::BADGE_FILES[$this->code])
                    ? 'https://cdn.jsdelivr.net/gh/luukhopman/football-logos@master/logos/Spain%20-%20LaLiga/'.rawurlencode(self::BADGE_FILES[$this->code])
                    : null),
        );
    }

    public function league(): BelongsTo
    {
        return $this->belongsTo(League::class);
    }

    public function players(): HasMany
    {
        return $this->hasMany(Player::class);
    }
}
