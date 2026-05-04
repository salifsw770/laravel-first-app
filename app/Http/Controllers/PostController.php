<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
     public function index()
    {
        $postsFromDB = Post::all();
//        dd($postsFromDB);
        return view('posts.index', ['posts'=> $postsFromDB]);
    }

    public function show(Post $post){

//         dd($post);

//        dd($singlePostsFromDB);
//        $singlePostsFromDB= Post::where('id', $postId)->first(); //select * from post where id=$postId
//        dd($singlePostsFromDB);

//        $singlePostsFromDB=Post::where('id', $postId)->get();//model object
//        dd(Post::where('title', 'Post 1')->get());
//        $singlePostsFromDB=Post::findOrFail($postId); //model object

//        $singlePostsFromDB=Post::find($postId); //model object
        return view('posts.show',['post'=>$post]) ;
    }
     public function create(){


         $allUsers=User::all();
//         dd($allUsers);

        return view('posts.create',['users'=>$allUsers]);
    }
     public function store(){
//         dd(request()->validate());
         request()->validate([
             'title'=>['required','min:3','max:255'],
             'description'=>['required','min:3','max:255'],
             'post_creator'=>['required','exists:users,id'],
         ]);
//         $post = new Post();
//         $post->title = request('title');
//         $post->description = request('description');
//         $post->user_id = request('post_creator');
//         $post->save();
//         dd(request('post_creator'));
         Post::create([
            'title'=>request('title'),
             'description'=>request('description'),
             'user_id'=>request('post_creator'),
         ]);
        return to_route('posts.index') ;
    }
    public function edit(Post $post){
        $allUsers=User::all();
//         dd($allUsers);
        return view('posts.edit',['post'=>$post],['users'=>$allUsers]);
    }
    public function update($postId){
        request()->validate([
            'title'=>['required','min:3','max:255'],
            'description'=>['required','min:3','max:255'],
            'post_creator'=>['required','exists:users,id'],
        ]);
//        dd($postId);
         $post=Post::find($postId);
         $post->update([
             'title'=>request('title'),
             'description'=>request('description'),
             'user_id'=>request('post_creator'),
         ]);
        return to_route('posts.show',$postId) ;
    }
    public function delete(Post $post){
         $post->delete();
//         Post::where('id',$post->id)
//             ->delete();
        return to_route('posts.index') ;
    }
}
