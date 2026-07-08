<!DOCTYPE html>
<html>
<head>
    <title>Projects</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>📦 Projects</h2>

        <div>
            <a href="/dashboard" class="btn btn-secondary btn-sm">⬅ Dashboard</a>
            <a href="{{ route('projects.create') }}" class="btn btn-primary btn-sm">+ Create Project</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">

            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Workspace</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                @foreach($projects as $project)
                    <tr>

                        <td>
                            <a href="{{ route('projects.show', $project->id) }}" class="text-decoration-none">
                                {{ $project->name }}
                            </a>
                        </td>

                        <td>{{ $project->workspace->name ?? '-' }}</td>

                        <td>
                            @if($project->status == 'active')
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Archived</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('projects.destroy', $project->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus project?')">
                                    Delete
                                </button>
                            </form>
                        </td>

                    </tr>
                @endforeach
                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>