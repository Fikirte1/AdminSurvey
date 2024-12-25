@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $survey->title }}</h1>
    <p>{{ $survey->description }}</p>

    @if($survey->photo)
        <img src="{{ asset('storage/' . $survey->photo) }}" alt="{{ $survey->title }}" class="img-fluid mb-3">
    @endif

    <h3>Questions</h3>
    <ul>
        @foreach($survey->questions as $question)
            <li>
                {{ $question->text }} ({{ ucfirst($question->type) }})
                @if($question->options)
                    <ul>
                        @foreach($question->options as $option)
                            <li>{{ $option->text }}</li>
                        @endforeach
                    </ul>
                @endif
            </li>
        @endforeach
    </ul>
</div>
@endsection
