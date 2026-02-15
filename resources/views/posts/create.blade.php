<!DOCTYPE html>
<html>
<head>
    <title>Generate AI Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h1>Create New Post</h1>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form action="{{ route('posts.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="topic" class="form-label">Topic</label>
        <input type="text" class="form-control" name="topic" id="topic" placeholder="e.g. The Future of AI" required>
    </div>

    <button type="submit" class="btn btn-primary">Generate with AI</button>
</form>

</body>
</html>