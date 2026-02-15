<!DOCTYPE html>
<html>
<head>
    <title>{{ $post->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<h1>{{ $post->title }}</h1>

@if($post->is_ai_generated)
    <span class="badge bg-success">AI Generated</span>
@endif

<div class="mt-4 p-3 border bg-light">
    <!-- nl2br converts new lines to <br> tags -->
    {!! nl2br(e($post->body)) !!}
</div>

<a href="{{ route('posts.create') }}" class="btn btn-secondary mt-3">Create Another</a>

</body>
</html>