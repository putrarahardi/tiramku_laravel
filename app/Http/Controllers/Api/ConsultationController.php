<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Rule;
use App\Models\Recommendation;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index(Request $request)
    {
        $consultations = Consultation::where('user_id', $request->user()->id)
            ->with('recommendation.rule')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return response()->json(['data' => $consultations]);
    }

    public function consult(Request $request)
    {
        $request->validate([
            'temperature' => 'required|numeric',
            'humidity' => 'required|numeric',
            'location' => 'required|string',
            'lighting' => 'required|string',
        ]);

        $temp = $request->temperature;
        $humid = $request->humidity;
        $loc = strtolower($request->location);
        $light = strtolower($request->lighting);

        $consultation = Consultation::create([
            'user_id' => $request->user()->id,
            'temperature' => $temp,
            'humidity' => $humid,
            'location' => $loc,
            'lighting' => $light,
        ]);

        $rules = Rule::all();
        $matchedRule = null;
        // $defaultRecommendation = "Jaga suhu sekitar 24-28°C dan kelembapan 80-90% untuk hasil maksimal.";

        foreach ($rules as $rule) {
            $tempMatch = true;
            if ($rule->condition_temperature_min !== null && $temp < $rule->condition_temperature_min) $tempMatch = false;
            if ($rule->condition_temperature_max !== null && $temp > $rule->condition_temperature_max) $tempMatch = false;

            $humidMatch = true;
            if ($rule->condition_humidity_min !== null && $humid < $rule->condition_humidity_min) $humidMatch = false;
            if ($rule->condition_humidity_max !== null && $humid > $rule->condition_humidity_max) $humidMatch = false;

            $locMatch = true;
            if ($rule->condition_location !== null && $loc !== strtolower($rule->condition_location)) $locMatch = false;

            $lightMatch = true;
            if ($rule->condition_lighting !== null && $light !== strtolower($rule->condition_lighting)) $lightMatch = false;

            if ($tempMatch && $humidMatch && $locMatch && $lightMatch) {
                $matchedRule = $rule;
                break;
            }
        }

        $recommendationText = $matchedRule ? $matchedRule->recommendation_text : $defaultRecommendation;
        $ruleId = $matchedRule ? $matchedRule->id : null;

        $recommendation = Recommendation::create([
            'consultation_id' => $consultation->id,
            'rule_id' => $ruleId,
            'recommendation_text' => $recommendationText,
        ]);

        return response()->json([
            'message' => 'Konsultasi berhasil',
            'data' => [
                'consultation' => $consultation,
                'recommendation' => $recommendation
            ]
        ], 200);
    }
}
