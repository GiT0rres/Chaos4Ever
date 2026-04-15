<?php

namespace App\Http\Controllers;

use App\Models\Drama;
use Illuminate\Http\Request;

class DramaController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'hot');

        $dramas = Drama::with('user')
            ->when($filter === 'recent', fn($q) => $q->latest())
            ->when($filter === 'mine', fn($q) => 
                $q->where('user_id', auth()->id() ?? 1)->latest()
            )
            ->when($filter === 'hot', fn($q) => 
                $q->orderByDesc('fire')->orderByDesc('stars')
            )
            ->paginate(20);

        return view('drama', compact('dramas', 'filter'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'content' => 'required|string|max:280',
            'badge'   => 'required|in:DRAMA ALERT,NOVO,POLÊMICA,URGENTE',
        ]);

        Drama::create([
    'content' => $request->content,
    'badge' => $request->badge,
    'user_id' => auth()->id(), // 🔥 ESSENCIAL
]);

        return redirect()->route('drama.index')
            ->with('toast', 'Drama publicado! 🔥');
    }

    public function update(Request $request, Drama $drama)
    {
        // 🔥 REMOVIDO authorize (vai quebrar sem login)
        // $this->authorize('update', $drama);

        $data = $request->validate([
            'content' => 'required|string|max:280',
            'badge'   => 'required|in:DRAMA ALERT,NOVO,POLÊMICA,URGENTE',
        ]);

        $drama->update($data);

        return redirect()->route('drama.index')
            ->with('toast', 'Drama atualizado! ✏️');
    }

    public function destroy(Drama $drama)
    {
        // 🔥 REMOVIDO authorize
        // $this->authorize('delete', $drama);

        $drama->delete();

        return redirect()->route('drama.index')
            ->with('toast', 'Drama excluído! 🗑️');
    }

    public function react(Request $request, Drama $drama)
    {
        $type = $request->validate([
            'type' => 'required|in:stars,fire'
        ])['type'];

        $drama->increment($type);

        return response()->json([
            'count' => $drama->fresh()->$type
        ]);
    }
}