<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MatchRule;
use Illuminate\Http\Request;

class MatchRuleController extends Controller
{
    public function index()
    {
        return view('admin.match-rules.index', [
            'rules' => MatchRule::current(),
        ]);
    }

    public function edit()
    {
        return view('admin.match-rules.edit', [
            'rules' => MatchRule::current(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'ranking_win_points' => ['required', 'integer', 'between:-2147483648,2147483647'],
            'ranking_draw_points' => ['required', 'integer', 'between:-2147483648,2147483647'],
            'ranking_loss_points' => ['required', 'integer', 'between:-2147483648,2147483647'],
        ], [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa bilangan bulat.',
            'between' => ':attribute berada di luar batas bilangan bulat yang didukung.',
        ], [
            'ranking_win_points' => 'Poin menang',
            'ranking_draw_points' => 'Poin seri',
            'ranking_loss_points' => 'Poin kalah',
        ]);

        MatchRule::current()->update($data);

        return redirect()
            ->route('admin.match-rules.index')
            ->with('success', 'Aturan pertandingan berhasil diperbarui. Ranking Global musim berjalan dihitung ulang.');
    }
}
