<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        // $posts=Post::with('user')
        // ->where('title','PHP OOP')
        //   $posts=Post::withwhereHas('user',function($query)
        //   {
        //     $query->where('name','Priya Reddy')
        //     ->orwhere("name","Sneha Sharma");
        //   })
        // ->get();

        $users=User::where("name","Priya Reddy")->get();
        $posts=Post::whereBelongsTo($users)->get();
        // return $users;
        // $posts=Post::with('user')->find(2);
        return $posts;
        // echo $posts->title . "<br>";
        //  echo $posts->description . "<br>";
        //   echo $posts->user->name . "<br>";
// $posts=Post::with('user')->get();
//         foreach($posts as $post)
//         {
//             echo "<div style='border: 1px solid green;margin:0 0 10px'>
//             <h3>$post->title</h3>
//             <span>{$post->user->name}</span>
//             <p>$post->description</p>
//             </div>";
//         }

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
