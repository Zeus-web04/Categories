@extends('layouts.post')

@section('content')
<div class="container">
    <h1>Posts</h1>

    @if($posts->isEmpty())
        <p>No posts found.</p>
    @else
        <ul>
            @foreach($posts as $post)
                <li>
                    <a href="{{ route('posts.show', $post->id) }}">
                        {{ $post->title }}
                    </a>
                    <br>
                    <small>Category:
                        <a href="{{ route('categories.show', $post->category->id) }}">
                            {{ $post->category->name }}
                        </a>
                    </small>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
