<!DOCTYPE html>
<html lang="vi">

<head>
    @vite('resources/css/app.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->title }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Merriweather', serif;
            background: #f8fafc;
            color: #1e293b;
            line-height: 1.7;
        }

        .article-container {
            max-width: 900px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        .article-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        h1 {
            font-size: 2.5rem;
            color: #1e40af;
            margin-bottom: 1rem;
            line-height: 1.3;
        }

        .image-wrapper {
            position: relative;
            margin: 2rem -3rem;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .article-image {
            width: 100%;
            height: auto;
            object-fit: cover;

        }

        .article-content {
            font-size: 1.125rem;
            line-height: 1.8;
            color: #334155;
            margin: 2rem 0;
            padding: 0 1rem;
        }

        .article-content p {
            margin-bottom: 1.5rem;
        }

        .article-meta {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 2rem;
            margin: 2rem 0;
            padding: 1rem;
            background: #f1f5f9;
            border-radius: 0.5rem;
            font-size: 0.9rem;
            color: #64748b;
        }

        .article-actions {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 3rem;
            padding: 1rem 0;
            border-top: 1px solid #e2e8f0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #475569;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
        }
    </style>
</head>

<body>
    @include('layouts.nav')

    <article class="article-container">
        <header class="article-header">
            <h1>{{ $article->title }}</h1>
            
            @if($article->created_at)
                <div class="article-meta">
                    <span>
                        <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Ngày đăng: {{ $article->created_at->format('d/m/Y H:i') }}
                    </span>
                    @if($article->user)
                        <span>
                            <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Tác giả: {{ $article->user->name }}
                        </span>
                    @endif
                </div>
            @endif
        </header>

        @if($article->image_path)
            <div class="image-wrapper">
                <img src="{{ asset('storage/' . $article->image_path) }}" 
                     alt="Ảnh minh họa cho {{ $article->title }}"
                     class="article-image">
            </div>
        @endif

        <div class="article-content">
            {{ $article->body }}
        </div>

        <div class="article-actions">
            <a href="{{ route('articles.index') }}" class="btn btn-secondary">
                ← Quay lại danh sách
            </a>
            @can('update', $article)
                <a href="{{ route('articles.edit', $article) }}" class="btn btn-primary">
                    Chỉnh sửa bài viết
                </a>
            @endcan
        </div>
    </article>
</body>

</html>