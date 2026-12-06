<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\FootballMatch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, FootballMatch $match): RedirectResponse
    {
        $data = $request->validate([
            'content' => ['required', 'string', 'min:2', 'max:500'],
        ], [
            'content.required' => 'Escriu un comentari abans de publicar-lo.',
            'content.min' => 'El comentari ha de tenir almenys 2 caràcters.',
            'content.max' => 'El comentari no pot superar els 500 caràcters.',
        ]);

        Comment::create([
            'match_id' => $match->id,
            'user_id' => $request->user()->id,
            'content' => $data['content'],
        ]);

        return redirect()
            ->to(route('matches.show', $match).'#comments')
            ->with('status', 'Comentari publicat.');
    }
}
