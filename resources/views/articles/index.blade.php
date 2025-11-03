<!DOCTYPE html>
<html lang="vi">

<head>
    @vite('resources/css/app.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang tin tức</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }

        .page-header {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: white;
            padding: 4rem 2rem;
            text-align: center;
            margin-bottom: 3rem;
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .page-description {
            font-size: 1.125rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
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

        .articles-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .articles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .article-card {
            background: white;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .article-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }

        .article-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .article-content {
            padding: 1.5rem;
        }

        .article-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.75rem;
            line-height: 1.4;
        }

        .article-excerpt {
            color: #64748b;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .article-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
        }

        .article-meta {
            font-size: 0.875rem;
            color: #94a3b8;
        }

        .success-alert {
            background: #bbf7d0;
            border-left: 4px solid #22c55e;
            color: #166534;
            padding: 1rem;
            margin-bottom: 2rem;
            border-radius: 0.5rem;
        }
    </style>
</head>

<body>
    @include('layouts.nav')

    <header class="page-header">
        <h1 class="page-title">Tin tức & Bài viết</h1>
        <p class="page-description">Khám phá những bài viết mới nhất và thông tin hữu ích</p>
        @auth
            <a href="{{ route('articles.create') }}" class="btn btn-primary mt-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Tạo bài viết mới
            </a>
        @endauth
    </header>

    <main class="articles-container">
        @if (session('success'))
            <div class="success-alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="articles-grid">
            @foreach ($articles as $article)
                <article class="article-card">
                    @if($article->image_path)
                        <img src="{{ asset('storage/' . $article->image_path) }}" 
                             alt="Ảnh minh họa cho {{ $article->title }}"
                             class="article-image">
                    @else
                        <img src="https://via.placeholder.com/400x200?text=No+Image" 
                             alt="Không có ảnh"
                             class="article-image">
                    @endif

                    <div class="article-content">
                        <h2 class="article-title">
                            <a href="{{ route('articles.show', $article) }}" class="hover:text-blue-600">
                                {{ $article->title }}
                            </a>
                        </h2>
                        
                        <p class="article-excerpt">
                            {{ Str::limit($article->body, 150) }}
                        </p>

                        <div class="article-footer">
                            <div class="article-meta">
                                {{ $article->created_at->format('d/m/Y') }}
                            </div>

                            <div class="flex gap-2">
                                <a href="{{ route('articles.show', $article) }}" 
                                   class="text-blue-600 hover:text-blue-800 font-medium">
                                    Xem thêm →
                                </a>
                            </div>
                        </div>

                        @canany(['update', 'delete'], $article)
                            <div class="flex gap-2 mt-3 pt-3 border-t border-gray-100">
                                @can('update', $article)
                                    <a href="{{ route('articles.edit', $article) }}" 
                                       class="text-sm px-3 py-1 bg-blue-50 text-blue-700 rounded-md hover:bg-blue-100">
                                        Chỉnh sửa
                                    </a>
                                @endcan

                                @can('delete', $article)
                                    <form action="{{ route('articles.destroy', $article) }}" 
                                          method="POST" 
                                          class="inline"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa bài viết này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-sm px-3 py-1 bg-red-50 text-red-700 rounded-md hover:bg-red-100">
                                            Xóa
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        @endcanany
                    </div>
                </article>
            @endforeach
        </div>
    </main>
</body>

</html>