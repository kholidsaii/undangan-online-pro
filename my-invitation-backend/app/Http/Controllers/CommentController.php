<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        // Ambil komentar terbaru di atas
        return response()->json(Comment::latest()->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'greeting' => 'required|string',
            'attendance' => 'required|in:Hadir,Tidak Hadir',
        ]);

        $comment = Comment::create($request->all());

        return response()->json($comment, 201);
    }
}