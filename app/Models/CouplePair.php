<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CouplePair extends Model
{
    protected $fillable = [
        'pair_id',
        // Person A
        'a_age', 'a_education', 'a_location', 'a_career_field',
        'a_career_ambition', 'a_openness', 'a_extraversion',
        'a_agreeableness', 'a_conscientiousness', 'a_chronotype',
        'a_spontaneity', 'a_love_language', 'a_emotional_expressiveness',
        // Person B
        'b_age', 'b_education', 'b_location', 'b_career_field',
        'b_career_ambition', 'b_openness', 'b_extraversion',
        'b_agreeableness', 'b_conscientiousness', 'b_chronotype',
        'b_spontaneity', 'b_love_language', 'b_emotional_expressiveness',
        // Targets
        'compatibility_score', 'compatible', 'relationship_longevity_months',
    ];

    protected $casts = [
        'compatible'                  => 'boolean',
        'a_career_ambition'           => 'float',
        'a_openness'                  => 'float',
        'a_extraversion'              => 'float',
        'a_agreeableness'             => 'float',
        'a_conscientiousness'         => 'float',
        'a_chronotype'                => 'float',
        'a_spontaneity'               => 'float',
        'a_emotional_expressiveness'  => 'float',
        'b_career_ambition'           => 'float',
        'b_openness'                  => 'float',
        'b_extraversion'              => 'float',
        'b_agreeableness'             => 'float',
        'b_conscientiousness'         => 'float',
        'b_chronotype'                => 'float',
        'b_spontaneity'               => 'float',
        'b_emotional_expressiveness'  => 'float',
        'compatibility_score'         => 'float',
    ];

    /** Scope: hanya yang compatible */
    public function scopeCompatible($query)
    {
        return $query->where('compatible', true);
    }

    /** Scope: filter lokasi Person A */
    public function scopeLocationA($query, $location)
    {
        return $query->where('a_location', $location);
    }

    /** Scope: filter career field Person A */
    public function scopeCareerA($query, $career)
    {
        return $query->where('a_career_field', $career);
    }

    /** Label pendidikan */
    public static function educationLabel(int $level): string
    {
        return match ($level) {
            1 => 'SMA',
            2 => 'D3/S1',
            3 => 'S2',
            4 => 'S3',
            default => 'Tidak Diketahui',
        };
    }
}
