@extends('layouts.categories')

@section('content')
<div class="container">
    <h1>Categories</h1>

    @if($categories->isEmpty())
        <p>No categories found.</p>
    @else
        <ul>
            @foreach($categories as $category)
                <li>
                    <a href="{{ route('categories.show', $category->id) }}">
                        {{ $category->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
