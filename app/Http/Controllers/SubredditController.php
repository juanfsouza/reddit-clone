<?php

namespace App\Http\Controllers;

use App\Models\Subreddit;
use Illuminate\Http\Request;

class SubredditController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subreddits = Subreddit::withCount('posts')
            ->orderBy('subscribers_count', 'desc')
            ->paginate(20);
        
        return view('subreddits.index', compact('subreddits'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Subreddit $subreddit)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subreddit $subreddit)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subreddit $subreddit)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subreddit $subreddit)
    {
        //
    }
}
