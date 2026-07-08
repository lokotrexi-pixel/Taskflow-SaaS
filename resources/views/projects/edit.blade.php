<!DOCTYPE html>
<html>
<head>
    <title>Edit Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <h2>✏ Edit Project</h2>

    <div class="card shadow-sm mt-3">
        <div class="card-body">

            <form method="POST" action="{{ route('projects.update', $project->id) }}">
                @csrf
                @method('PUT')

                

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" value="{{ $project->name }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control">{{ $project->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="active" {{ $project->status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="archived" {{ $project->status == 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>

                <button class="btn btn-primary">Update</button>
                <a href="/projects" class="btn btn-secondary">Cancel</a>

            </form>

        </div>
    </div>

</div>

</body>
</html>