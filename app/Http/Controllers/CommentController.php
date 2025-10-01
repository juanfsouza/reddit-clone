<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Armazena um novo comentário
     */
    public function store(Request $request, Post $post)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:comments,id',
        ]);

        $comment = Comment::create([
            'content' => $request->content,
            'user_id' => Auth::user()->id,
            'post_id' => $post->id,
            'parent_id' => $request->parent_id,
            'votes_count' => 0,
            'is_approved' => true,
        ]);

        // Atualizar contador de comentários do post
        $post->increment('comments_count');

        return response()->json([
            'success' => true,
            'comment' => $comment->load('user'),
            'message' => 'Comentário adicionado com sucesso!'
        ]);
    }

    /**
     * Atualiza um comentário
     */
    public function update(Request $request, Comment $comment)
    {
        // Verificar se o usuário é o dono do comentário
        if ($comment->user_id !== Auth::user()->id) {
            return response()->json(['error' => 'Não autorizado'], 403);
        }

        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $comment->update([
            'content' => $request->content,
        ]);

        return response()->json([
            'success' => true,
            'comment' => $comment->load('user'),
            'message' => 'Comentário atualizado com sucesso!'
        ]);
    }

    /**
     * Remove um comentário
     */
    public function destroy(Comment $comment)
    {
        // Verificar se o usuário é o dono do comentário
        if ($comment->user_id !== Auth::user()->id) {
            return response()->json(['error' => 'Não autorizado'], 403);
        }

        // Decrementar contador de comentários do post
        $comment->post->decrement('comments_count');

        $comment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Comentário removido com sucesso!'
        ]);
    }

    /**
     * Obtém comentários de um post com replies
     */
    public function getComments(Post $post)
    {
        $comments = Comment::with(['user', 'replies.user', 'votes'])
            ->where('post_id', $post->id)
            ->whereNull('parent_id')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'comments' => $comments
        ]);
    }
}
