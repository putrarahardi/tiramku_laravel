<?php

namespace App\Http\Controllers;

use App\Models\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RuleAdminController extends Controller
{
    public function index()
    {
        $rules = Rule::latest()->paginate(10);
        return view('admin.rules.index', compact('rules'));
    }

    public function create()
    {
        return view('admin.rules.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'condition_temperature_min' => 'nullable|numeric',
            'condition_temperature_max' => 'nullable|numeric',
            'condition_humidity_min' => 'nullable|numeric',
            'condition_humidity_max' => 'nullable|numeric',
            'condition_location' => 'nullable|string',
            'condition_lighting' => 'nullable|string',
            'recommendation_text' => 'required|string',
        ]);

        Rule::create($validated);
        return redirect()->route('rules.index')->with('success', 'Aturan Pakar berhasil ditambahkan.');
    }

    public function edit(Rule $rule)
    {
        return view('admin.rules.edit', compact('rule'));
    }

    public function update(Request $request, Rule $rule)
    {
        $validated = $request->validate([
            'condition_temperature_min' => 'nullable|numeric',
            'condition_temperature_max' => 'nullable|numeric',
            'condition_humidity_min' => 'nullable|numeric',
            'condition_humidity_max' => 'nullable|numeric',
            'condition_location' => 'nullable|string',
            'condition_lighting' => 'nullable|string',
            'recommendation_text' => 'required|string',
        ]);

        $rule->update($validated);
        return redirect()->route('rules.index')->with('success', 'Aturan Pakar berhasil diperbarui.');
    }

    public function destroy(Rule $rule)
    {
        $rule->delete();
        return redirect()->route('rules.index')->with('success', 'Aturan Pakar berhasil dihapus.');
    }
}
