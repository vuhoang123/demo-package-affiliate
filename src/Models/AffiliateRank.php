<?php

namespace OneDigi\Affiliate\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AffiliateRank extends Model
{
    protected $fillable = [
        'name',
        'commission_rate',
        'min_earned',
        'color',
        'is_active',
    ];

    protected $casts = [
        'commission_rate' => 'float',
        'min_earned' => 'float',
        'is_active' => 'boolean',
    ];

    public function getTable(): string
    {
        return config('affiliate.tables.affiliate_ranks', 'affiliate_ranks');
    }

    public function affiliates(): HasMany
    {
        return $this->hasMany(Affiliate::class, 'rank_id');
    }

    public static function buildDerivedPalette(string $rankName, ?string $rankColorRaw): array
    {
        $rankKey = strtolower(trim($rankName));
        $rankColorRaw = strtoupper(trim((string) ($rankColorRaw ?? '')));
        $rankColor = self::isHexColor($rankColorRaw) ? $rankColorRaw : match (true) {
            str_contains($rankKey, 'diamond') => '#09AECA',
            str_contains($rankKey, 'gold') => '#EAB308',
            default => '#64748B',
        };

        $text = (str_contains($rankKey, 'silver') || self::isLowSaturation($rankColor))
            ? '#1f1f1f'
            : $rankColor;
        $border = str_contains($rankKey, 'diamond')
            ? '#2563eb'
            : (str_contains($rankKey, 'gold') ? $rankColor : self::mixHex($rankColor, '#ffffff', 0.70));
        $bgMid = self::mixHex($rankColor, '#ffffff', 0.92);
        $bgEnd = self::mixHex($rankColor, '#ffffff', 0.55);

        return [
            'border' => $border,
            'text' => $text,
            'badge' => $rankColor,
            'bonus_text' => '#ffffff',
            'bg' => "linear-gradient(100deg, #ffffff 0%, {$bgMid} 48%, {$bgEnd} 100%)",
        ];
    }

    private static function isHexColor(string $value): bool
    {
        return (bool) preg_match('/^#[0-9a-fA-F]{6}$/', $value);
    }

    private static function hexToRgb(string $hex): array
    {
        $hex = ltrim($hex, '#');

        return [
            hexdec(substr($hex, 0, 2)),
            hexdec(substr($hex, 2, 2)),
            hexdec(substr($hex, 4, 2)),
        ];
    }

    private static function mixHex(string $baseHex, string $mixHex, float $mixRatio): string
    {
        $mixRatio = max(0.0, min(1.0, $mixRatio));
        [$br, $bg, $bb] = self::hexToRgb($baseHex);
        [$mr, $mg, $mb] = self::hexToRgb($mixHex);

        return sprintf(
            '#%02x%02x%02x',
            (int) round($br + ($mr - $br) * $mixRatio),
            (int) round($bg + ($mg - $bg) * $mixRatio),
            (int) round($bb + ($mb - $bb) * $mixRatio)
        );
    }

    private static function isLowSaturation(string $hex): bool
    {
        [$r, $g, $b] = self::hexToRgb($hex);

        return (max($r, $g, $b) - min($r, $g, $b)) < 24;
    }
}
