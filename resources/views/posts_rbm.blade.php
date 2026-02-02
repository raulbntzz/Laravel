<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog RBM - Posts</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 20px auto; padding: 0 20px; }
        h1 { color: #333; }
        .post { border: 1px solid #ddd; padding: 20px; margin: 20px 0; }
        .comment { background: #f5f5f5; padding: 10px; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>Blog RBM</h1>

    @forelse($posts as $post)
        <div class="post">
            <h2>{{ $post->title }}</h2>
            <p><strong>{{ $post->user->name }}</strong> - {{ $post->created_at->diffForHumans() }}</p>
            <p>{{ $post->content }}</p>

            <h3>Comentarios ({{ $post->comments->count() }})</h3>
            @forelse($post->comments as $comment)
                <div class="comment">
                    <strong>{{ $comment->user->name }}</strong> - {{ $comment->created_at->diffForHumans() }}<br>
                    {{ $comment->content }}
                </div>
            @empty
                <p>No hay comentarios</p>
            @endforelse
        </div>
    @empty
        <p>No hay posts</p>
    @endforelse

    <p><em>Eager Loading: Post::with(['user', 'comments.user'])</em></p>
</body>
</html>
