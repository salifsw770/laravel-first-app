@extends('layouts.app')

@section('title') Edit @endsection

@section('content')
{{--
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif --}}

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
    <form method="POST" action="{{route('posts.update',$post->id)}}">
        @csrf
       @method('put')
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input name="title" type="text" class="form-control"  value="{{ old('title', $post->title) }}">
        </div>
        <div class="mb-3">
            <label  class="form-label">Description</label>
            <textarea name="description" class="form-control"  rows="3"  >{{ old('description', $post->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label  class="form-label">Post Creator</label>
            <select name="post_creator" class="form-control">
                 @foreach($users as $user)
                    <option @selected($post->user_id == $user->id) value="{{$user->id}}">{{$user->name}}</option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-success">modifier</button>
    </form>


@endsection
