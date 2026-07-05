<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CsvImportSeeder extends Seeder
{
    public function run(): void
    {
        $csvPath = base_path('cupid_algorithm_dataset.csv');

        if (! file_exists($csvPath)) {
            $this->command->error("File CSV tidak ditemukan: {$csvPath}");
            return;
        }

        $this->command->info('Memulai import dataset CUPID...');

        // Kosongkan tabel dulu
        DB::table('couple_pairs')->truncate();

        $handle = fopen($csvPath, 'r');
        $header = fgetcsv($handle); // skip header

        $chunk  = [];
        $total  = 0;
        $chunkSize = 1000;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 30) continue;

            $chunk[] = [
                'pair_id'                     => (int) $row[0],
                'a_age'                       => (int) $row[1],
                'a_education'                 => (int) $row[2],
                'a_location'                  => $row[3],
                'a_career_field'              => $row[4],
                'a_career_ambition'           => (float) $row[5],
                'a_openness'                  => (float) $row[6],
                'a_extraversion'              => (float) $row[7],
                'a_agreeableness'             => (float) $row[8],
                'a_conscientiousness'         => (float) $row[9],
                'a_chronotype'                => (float) $row[10],
                'a_spontaneity'               => (float) $row[11],
                'a_love_language'             => $row[12],
                'a_emotional_expressiveness'  => (float) $row[13],
                'b_age'                       => (int) $row[14],
                'b_education'                 => (int) $row[15],
                'b_location'                  => $row[16],
                'b_career_field'              => $row[17],
                'b_career_ambition'           => (float) $row[18],
                'b_openness'                  => (float) $row[19],
                'b_extraversion'              => (float) $row[20],
                'b_agreeableness'             => (float) $row[21],
                'b_conscientiousness'         => (float) $row[22],
                'b_chronotype'                => (float) $row[23],
                'b_spontaneity'               => (float) $row[24],
                'b_love_language'             => $row[25],
                'b_emotional_expressiveness'  => (float) $row[26],
                'compatibility_score'         => (float) $row[27],
                'compatible'                  => (int) $row[28],
                'relationship_longevity_months' => (int) $row[29],
                'created_at'                  => now(),
                'updated_at'                  => now(),
            ];

            if (count($chunk) >= $chunkSize) {
                DB::table('couple_pairs')->insert($chunk);
                $total += count($chunk);
                $chunk = [];
                $this->command->info("  → Imported: {$total} rows...");
            }
        }

        // Sisa data
        if (!empty($chunk)) {
            DB::table('couple_pairs')->insert($chunk);
            $total += count($chunk);
        }

        fclose($handle);
        $this->command->info("✅ Import selesai! Total: {$total} baris.");
    }
}
