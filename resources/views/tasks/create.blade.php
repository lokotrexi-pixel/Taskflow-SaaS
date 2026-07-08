<!DOCTYPE html>
<html>
<head>
    <title>Create Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <h3>➕ Create Task</h3>

    @if($projects->isEmpty())

        <div class="alert alert-warning">
            <h5>Belum ada Project</h5>

            <p>
                Untuk membuat Task, silakan buat Project terlebih dahulu
                pada Workspace yang sedang aktif.
            </p>

            <a href="{{ route('projects.create') }}" class="btn btn-primary">
                + Create Project
            </a>

            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

    @else

        <form method="POST" action="{{ route('tasks.store') }}" class="card p-4">

            @csrf

            <div class="mb-3">
                <label class="form-label">Project</label>

                <select name="project_id" class="form-control">

                    @foreach($projects as $project)

                        <option value="{{ $project->id }}">
                            {{ $project->name }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Title</label>

                <input
                    type="text"
                    name="title"
                    class="form-control"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>

                <textarea
                    name="description"
                    class="form-control"
                    rows="4"
                ></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>

              <select name="status" class="form-control">
    <option value="todo" selected>Todo</option>
    <option value="doing">In Progress</option>
    <option value="done">Done</option>
</select>
            </div>

            <div class="mb-3">
                <label class="form-label">Deadline</label>

                <input
                    type="date"
                    name="deadline"
                    class="form-control"
                >
            </div>

            <button class="btn btn-success">
                Save
            </button>

            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    @endif

</div>

</body>
</html>