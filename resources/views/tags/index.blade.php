@extends('layouts.tags')

@section('content')
<div class="container">
    <h1>Tags</h1>

    @if($tags->isEmpty())
        <p>No tags found.</p>
    @else
        <ul>
            @foreach($tags as $tag)
                <li>
                    <a href="{{ route('tags.show', $tag->id) }}">
                        {{ $tag->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
