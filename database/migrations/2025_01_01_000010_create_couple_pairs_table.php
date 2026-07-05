<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('couple_pairs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pair_id')->unique();

            // Person A
            $table->unsignedTinyInteger('a_age');
            $table->unsignedTinyInteger('a_education');
            $table->string('a_location', 20);
            $table->string('a_career_field', 50);
            $table->float('a_career_ambition');
            $table->float('a_openness');
            $table->float('a_extraversion');
            $table->float('a_agreeableness');
            $table->float('a_conscientiousness');
            $table->float('a_chronotype');
            $table->float('a_spontaneity');
            $table->string('a_love_language', 30);
            $table->float('a_emotional_expressiveness');

            // Person B
            $table->unsignedTinyInteger('b_age');
            $table->unsignedTinyInteger('b_education');
            $table->string('b_location', 20);
            $table->string('b_career_field', 50);
            $table->float('b_career_ambition');
            $table->float('b_openness');
            $table->float('b_extraversion');
            $table->float('b_agreeableness');
            $table->float('b_conscientiousness');
            $table->float('b_chronotype');
            $table->float('b_spontaneity');
            $table->string('b_love_language', 30);
            $table->float('b_emotional_expressiveness');

            // Targets
            $table->float('compatibility_score');
            $table->boolean('compatible');
            $table->unsignedSmallInteger('relationship_longevity_months');

            $table->timestamps();

            // Indexes untuk search/filter
            $table->index('compatible');
            $table->index('a_location');
            $table->index('b_location');
            $table->index('a_career_field');
            $table->index('b_career_field');
            $table->index('compatibility_score');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('couple_pairs');
    }
};
