<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    private $posts = [
        [
            'id' => 1,
            'title' => 'title 1',
            'description' => 'description for post 1',
            'creator' => 'Kareem',
            'created_at' => '2018-04-10'
        ],
        [
            'id' => 2,
            'title' => 'title 2',
            'description' => 'description for post 2',
            'creator' => 'Mohamed',
            'created_at' => '2018-04-12'
        ],
        [
            'id' => 3,
            'title' => 'title 3',
            'description' => 'description for post 3',
            'creator' => 'Ahmed',
            'created_at' => '2018-04-13'
        ]
    ];

    public function index()
    {
        return view('posts.index', ['posts' => $this->posts]);
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $createdPost = [
            'id' => count($this->posts) + 1,
            'title' => $request->title,
            'description' => $request->description,
            'creator' => $request->creator,
            'created_at' => now()->toDateString()
        ];

        $this->posts[] = $createdPost;
        return redirect()->route('posts.index');
    }

    public function destroy($id)
    {
        $this->posts = array_filter($this->posts, function ($post) use ($id) {
            return $post['id'] != $id;
        });

        return redirect()->route('posts.index');
    }
}