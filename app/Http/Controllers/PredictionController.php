<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PredictionController extends Controller
{
    private string $mlServiceUrl;

    public function __construct()
    {
        $this->mlServiceUrl = env('ML_SERVICE_URL', 'http://127.0.0.1:8001');
    }

    /** Tampilkan form prediksi */
    public function form()
    {
        $locations     = ['Urban', 'Suburban', 'Rural'];
        $careerFields  = [
            'Tech', 'Healthcare', 'Finance', 'Education', 'Law',
            'Science', 'Marketing', 'Creative Arts', 'Entrepreneurship', 'Other'
        ];
        $loveLanguages = [
            'Words of Affirmation', 'Acts of Service',
            'Receiving Gifts', 'Quality Time', 'Physical Touch'
        ];

        return view('prediction.index', compact('locations', 'careerFields', 'loveLanguages'));
    }

    /** Proses prediksi via Python FastAPI */
    public function predict(Request $request)
    {
        $request->validate([
            'a_age'                      => 'required|integer|min:18|max:80',
            'a_education'                => 'required|integer|between:1,4',
            'a_location'                 => 'required|string',
            'a_career_field'             => 'required|string',
            'a_career_ambition'          => 'required|numeric|between:0,1',
            'a_openness'                 => 'required|numeric|between:0,1',
            'a_extraversion'             => 'required|numeric|between:0,1',
            'a_agreeableness'            => 'required|numeric|between:0,1',
            'a_conscientiousness'        => 'required|numeric|between:0,1',
            'a_chronotype'               => 'required|numeric|between:0,1',
            'a_spontaneity'              => 'required|numeric|between:0,1',
            'a_love_language'            => 'required|string',
            'a_emotional_expressiveness' => 'required|numeric|between:0,1',
            'b_age'                      => 'required|integer|min:18|max:80',
            'b_education'                => 'required|integer|between:1,4',
            'b_location'                 => 'required|string',
            'b_career_field'             => 'required|string',
            'b_career_ambition'          => 'required|numeric|between:0,1',
            'b_openness'                 => 'required|numeric|between:0,1',
            'b_extraversion'             => 'required|numeric|between:0,1',
            'b_agreeableness'            => 'required|numeric|between:0,1',
            'b_conscientiousness'        => 'required|numeric|between:0,1',
            'b_chronotype'               => 'required|numeric|between:0,1',
            'b_spontaneity'              => 'required|numeric|between:0,1',
            'b_love_language'            => 'required|string',
            'b_emotional_expressiveness' => 'required|numeric|between:0,1',
        ]);

        try {
            $response = Http::timeout(30)->post("{$this->mlServiceUrl}/predict", $request->except('_token'));

            if ($response->successful()) {
                $result = $response->json();
                return view('prediction.result', compact('result') + ['input' => $request->all()]);
            }

            return back()->with('error', 'ML Service error: ' . $response->body());
        } catch (\Exception $e) {
            return back()->with('error', 'ML Service tidak tersedia. Pastikan Python FastAPI berjalan di port 8001. Error: ' . $e->getMessage());
        }
    }
}
