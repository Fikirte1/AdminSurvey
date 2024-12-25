<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Surveys</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h1 class="h4 mb-0">Your Surveys</h1>
                <a href="{{ route('surveys.create') }}" class="btn btn-light btn-sm">Create New Survey</a>
            </div>
            <div class="card-body">
                @if ($surveys->isEmpty())
                    <div class="text-center my-4">
                        <p class="text-muted">No surveys found. Create your first survey!</p>
                        <a href="{{ route('surveys.create') }}" class="btn btn-primary">Create New Survey</a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">Photo</th>
                                    <th scope="col">Title</th>
                                    <th scope="col">Link</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($surveys as $survey)
                                <td>
                                    @if($survey->photo_path)
                                        <img src="{{ asset('storage/' . $survey->photo_path) }}" alt="Survey Photo" style="width: 50px; height: 50px;">
                                    @else
                                        <span>No Image</span>
                                    @endif
                                </td>


                                        <td>{{ $survey->title }}</td>
                                        <td>
                                            <a href="{{ route('surveys.show', $survey->id) }}" class="text-decoration-none text-primary">
                                                View Survey
                                            </a>
                                        </td>
                                        <td>
                                            <a href="{{ route('surveys.edit', $survey->id) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
                                            <form action="{{ route('surveys.destroy', $survey->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                @if(session('link'))
                    <div class="alert alert-info mt-3">
                        <p class="mb-0">Share this link to access your survey: 
                            <a href="{{ url('/surveys/' . session('link')) }}" class="text-primary">{{ url('/surveys/' . session('link')) }}</a>
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
