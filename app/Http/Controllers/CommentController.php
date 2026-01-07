<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required',
            'item_id' => 'required|exists:items,id',
            'parent_id' => 'nullable|exists:comments,id'
        ]);

        Comment::create([
            'content' => $request->content,
            'item_id' => $request->item_id,
            'parent_id' => $request->parent_id,
            'user_id' => auth()->id()
        ]);

        return back();
    }
}
