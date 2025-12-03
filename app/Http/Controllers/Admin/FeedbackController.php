<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeedbackController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        
        $feedbacks = Feedback::when($search, function ($query) use ($search) {
                return $query->where('name', 'like', "%{$search}%")
                           ->orWhere('email', 'like', "%{$search}%")
                           ->orWhere('message', 'like', "%{$search}%");
            })
            ->when($status === 'read', function ($query) {
                return $query->where('is_read', true);
            })
            ->when($status === 'unread', function ($query) {
                return $query->where('is_read', false);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.feedback.index', compact('feedbacks', 'search', 'status'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.feedback.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'message' => 'required|string|min:10',
        ]);

        Feedback::create([
            'name'    => $validated['name'],
            'email'   => $validated['email'],
            'message' => $validated['message'],
            'is_read' => false,
        ]);

        return redirect()->route('admin.feedback.index')
            ->with('success', 'Feedback berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $feedback = Feedback::findOrFail($id);
        
        // Mark as read when viewing
        if (!$feedback->is_read) {
            $feedback->update(['is_read' => true]);
        }

        return view('admin.feedback.show', compact('feedback'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $feedback = Feedback::findOrFail($id);
        return view('admin.feedback.edit', compact('feedback'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $feedback = Feedback::findOrFail($id);

        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'message' => 'required|string|min:10',
            'is_read' => 'required|boolean',
        ]);

        $feedback->update($validated);

        return redirect()->route('admin.feedback.index')
            ->with('success', 'Feedback berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->delete();

        return redirect()->route('admin.feedback.index')
            ->with('success', 'Feedback berhasil dihapus.');
    }

    /**
     * Mark feedback as read.
     */
    public function markAsRead($id)
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->update(['is_read' => true]);

        return redirect()->back()
            ->with('success', 'Feedback ditandai sebagai sudah dibaca.');
    }

    /**
     * Mark feedback as unread.
     */
    public function markAsUnread($id)
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->update(['is_read' => false]);

        return redirect()->back()
            ->with('success', 'Feedback ditandai sebagai belum dibaca.');
    }
}