<!-- resources/views/surveys/edit.blade.php -->
@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Edit Survey</h1>
        
        <!-- Form for editing the survey -->
        <form action="{{ route('surveys.update', $survey->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="title">Survey Title</label>
                <input type="text" class="form-control" name="title" value="{{ old('title', $survey->title) }}" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control" name="description" required>{{ old('description', $survey->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="photo">Survey Photo</label>
                <input type="file" class="form-control" name="photo">
                @if($survey->photo_path)
                    <img src="{{ asset('storage/' . $survey->photo_path) }}" alt="Survey Photo" style="width: 100px;">
                @endif
            </div>

            <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
    </div>
@endsection
