<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\MuseumCache;

class KaryaController extends Controller
{
    public function index()
    {
        $karyas = Project::with('user')
            ->approved()
            ->latest()
            ->get();

        return view('karya', compact('karyas'));
    }

    public function show(Project $project)
    {
        $project->load('user');

        $comments = $project->comments()
            ->whereNull('parent_id')
            ->with(['user', 'replies.user'])
            ->latest()
            ->get();

        $commentsCount = $project->comments()->count();

        // Sudah di-like? User login dicek dari database, tamu dari session
        $liked = Auth::check()
            ? $project->likes()->where('user_id', Auth::id())->exists()
            : in_array($project->id, session('guest_likes', []));

        return view('karya.detail', compact('project', 'comments', 'commentsCount', 'liked'));
    }

    // Like ditangani InteractionController@toggleLike (tamu & user login)

    public function comment(Request $request, Project $project)
    {
        $data = $request->validate([
            'comment'    => 'required|string|max:500',
            'type'       => 'required|in:text,gif',
            // GIF hanya boleh dari Giphy, supaya tidak bisa disisipi URL sembarangan
            'attachment' => 'nullable|required_if:type,gif|url|starts_with:https://media.giphy.com/',
            'parent_id'  => 'nullable|integer',
        ]);

        // Balasan selalu ditempelkan ke komentar induk (gaya Instagram, hanya 1 level)
        $parentId = null;
        if (!empty($data['parent_id'])) {
            $parent   = $project->comments()->findOrFail($data['parent_id']);
            $parentId = $parent->parent_id ?? $parent->id;
        }

        $comment = $project->comments()->create([
            'user_id'    => $request->user()->id,
            'parent_id'  => $parentId,
            'body'       => $data['comment'],
            'type'       => $data['type'],
            'attachment' => $data['type'] === 'gif' ? $data['attachment'] : null,
        ]);

        $comment->load('user');

        MuseumCache::flush('komentar.' . $project->id);

        return response()->json([
            'success'        => true,
            'parent_id'      => $comment->parent_id,
            'html'           => view('karya._comment', [
                                    'c'     => $comment,
                                    'reply' => (bool) $comment->parent_id,
                                ])->render(),
            'total_comments' => $project->comments()->count(),
        ]);
    }

    public function updateComment(Request $request, Project $project, Comment $comment)
    {
        if ($comment->project_id !== $project->id) {
            abort(404);
        }
        if ($comment->user_id !== Auth::id()) {
            abort(403);
        }
        if ($comment->created_at->diffInMinutes(now()) > 5) {
            return response()->json(['success' => false, 'message' => 'Komentar tidak dapat diedit setelah 5 menit.'], 403);
        }

        $data = $request->validate([
            'comment' => 'required|string|max:500',
        ]);

        $comment->update(['body' => $data['comment']]);
        MuseumCache::flush('komentar.' . $project->id);

        return response()->json(['success' => true, 'body' => $comment->body]);
    }

    public function deleteComment(Request $request, Project $project, Comment $comment)
    {
        if ($comment->project_id !== $project->id) {
            abort(404);
        }

        $user = $request->user();

        // Admin & superadmin bertindak sebagai moderator: boleh menghapus komentar
        // siapa pun dan kapan pun (misalnya komentar kasar yang sudah lama).
        $isModerator = $user && ($user->isAdmin() || $user->isSuperAdmin());

        if (! $isModerator) {
            if ($comment->user_id !== $user?->id) {
                abort(403);
            }
            if ($comment->created_at->diffInMinutes(now()) > 5) {
                return response()->json(['success' => false, 'message' => 'Komentar tidak dapat dihapus setelah 5 menit.'], 403);
            }
        }

        // Balasan ikut terhapus bersama komentar induk (onDelete cascade),
        // jadi sampaikan jumlah yang benar-benar hilang ke sisi klien.
        $deletedCount = 1 + ($comment->parent_id ? 0 : $comment->replies()->count());

        $comment->delete();
        MuseumCache::flush('komentar.' . $project->id);

        return response()->json(['success' => true, 'deleted_count' => $deletedCount]);
    }
}