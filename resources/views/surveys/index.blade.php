<!-- @extends('layouts.app')

@section('content')

<div class="container">

    <h1>Your Surveys</h1>

@if (count($surveys) == 0)
    <p>No surveys found. Create your first survey!</p>
    @else
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Link</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($surveys as $survey)
                    <tr>
                        <td>{{ $survey->title }}</td>
                        <td>
                            <a href="{{ route('surveys.show', $survey->id) }}">
                                {{ route('surveys.show', $survey->id) }}
                            </a>
                        </td>
                        <td>
                            <a href="{{ route('surveys.edit', $survey->id) }}" class="btn btn-sm btn-secondary">Edit</a>
                            <form action="{{ route('surveys.destroy', $survey->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
        <br>
        <a href="{{ route('surveys.show', $survey->unique_link) }}">View Survey</a>

    </div>
@endif
<a href="{{ route('surveys.create') }}" class="btn btn-primary mt-3">Create New Survey</a>
</div>
@endsection -->


@extends('layouts.app')

@section('content')
<div class="container">
    <h1>All Surveys</h1>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('surveys.create') }}" class="btn btn-primary mb-3">Create New Survey</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Description</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($surveys as $survey)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $survey->title }}</td>
                    <td>{{ $survey->description }}</td>
                    <td>{{ $survey->start_date }}</td>
                    <td>{{ $survey->end_date }}</td>
                    <td>
                        <a href="{{ route('surveys.show', $survey->id) }}" class="btn btn-info btn-sm">View</a>
                        <a href="{{ route('surveys.edit', $survey->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('surveys.destroy', $survey->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No surveys found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
