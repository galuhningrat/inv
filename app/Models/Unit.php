<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'category',
        'asset_id_code',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }

    public function assetRequests()
    {
        return $this->hasMany(AssetRequest::class);
    }

    public function locations()
    {
        return $this->hasMany(Location::class);
    }

    public static function relatedUnitIds(?int $unitId): array
    {
        if (! $unitId) return [];
        $unit = self::find($unitId);
        if (! $unit) return [$unitId];

        $name = mb_strtolower($unit->name);
        $keywords = [];
        if (str_contains($name, 'elektro')) {
            $keywords = ['elektro'];
        } elseif (str_contains($name, 'informatika') || str_contains($name, 'komputer')) {
            $keywords = ['informatika', 'komputer'];
        } elseif (str_contains($name, 'mesin')) {
            $keywords = ['mesin'];
        }

        if (empty($keywords)) {
            return [$unitId];
        }

        return self::where(function ($q) use ($keywords) {
            foreach ($keywords as $kw) {
                $q->orWhere('name', 'ilike', "%{$kw}%");
            }
        })->pluck('id')->push($unitId)->unique()->values()->all();
    }
}
