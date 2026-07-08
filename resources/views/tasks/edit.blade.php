<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h3>✏ Edit Task</h3>

    @if($projects->isEmpty())

        <div class="alert alert-warning">
            <h5>Tidak ada Project</h5>

            <p>
                Workspace aktif belum memiliki Project.
                Silakan buat Project terlebih dahulu.
            </p>

            <a href="{{ route('projects.create') }}" class="btn btn-primary">
                + Create Project
            </a>

            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

    @else

        <form method="POST" action="{{ route('tasks.update', $task->id) }}" class="card p-4">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Project</label>

                <select name="project_id" class="form-control">

                    @foreach($projects as $project)

                        <option
                            value="{{ $project->id }}"
                            {{ $task->project_id == $project->id ? 'selected' : '' }}
                        >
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
                    value="{{ old('title', $task->title) }}"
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
                >{{ old('description', $task->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>

               <select name="status" class="form-control">

    <option value="todo" {{ $task->status == 'todo' ? 'selected' : '' }}>
        Todo
    </option>

    <option value="doing" {{ $task->status == 'doing' ? 'selected' : '' }}>
        In Progress
    </option>

    <option value="done" {{ $task->status == 'done' ? 'selected' : '' }}>
        Done
    </option>

</select>
            </div>

            <div class="mb-3">
                <label class="form-label">Deadline</label>

                <input
                    type="date"
                    name="deadline"
                    value="{{ old('deadline', $task->deadline) }}"
                    class="form-control"
                >
            </div>

            <button class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    @endif

</div>

</body>
</html>