<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Tag;


class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::with('tags')->get(); // Replace 2 with the actual ID you want to find
      //  return $posts;

            foreach ($posts as $post) {
                echo "<h2>$post->title</h2>";
                echo "<h2>$post->description</h2>";
                foreach ($post->tags as $tag) {
                    $pivot = $tag->pivot;
                    echo "<p> $tag->tag_name / </p>";
                    echo "<p>"
        . $pivot->taggable_id . " / "
        . $pivot->tag_id . " / "
        . $pivot->taggable_type
        . "</p>";
                }
            
            }
            
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $post = Post::create([
            "title" => "My First Post",
            "description" => "Aksay  post"
        ]);

        $post->tags()->create([
            "tag_name" => "Akshay jadhav",
        ]);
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
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
