<!DOCTYPE html>
<html>
<head>
    <title>Edit Workspace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <h2>✏ Edit Workspace</h2>

    <div class="card shadow-sm mt-3">
        <div class="card-body">

            <form method="POST" action="{{ route('workspaces.update', $workspace->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Name</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $workspace->name) }}"
                        required>
                </div>

                <div class="mb-3">
                    <label>Description</label>
                    <textarea
                        name="description"
                        class="form-control">{{ old('description', $workspace->description) }}</textarea>
                </div>

                <button class="btn btn-primary">Update</button>
                <a href="{{ route('workspaces.index') }}" class="btn btn-secondary">Cancel</a>

            </form>

        </div>
    </div>

</div>

</body>
</html>