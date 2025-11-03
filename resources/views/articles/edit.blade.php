<!DOCTYPE html>
<html lang="vi">

<head>
    @vite('resources/css/app.css')
    <meta charset="UTF-8">
    <title>Chỉnh sửa bài viết</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9fafb;
            color: #333;
            padding: 20px;
        }

        .form-container {
            max-width: 600px;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
        }

        input[type=text],
        textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            padding: 8px 16px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .error {
            color: red;
            font-size: 14px;
            margin-bottom: 8px;
        }

        img {
            width: 200px;
            height: 140px;
            object-fit: cover;
            margin-bottom: 12px;
            border-radius: 6px;
        }
    </style>
</head>

<body>
    @include('layouts.nav')

    <div class="form-container">
        <h2>Chỉnh sửa bài viết</h2>

        <form action="{{ route('articles.update', $article) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <label>Tiêu đề</label>
            <input type="text" name="title" value="{{ old('title', $article->title) }}">
            @error('title') <div class="error">{{ $message }}</div> @enderror

            <label>Nội dung</label>
            <textarea name="body" rows="6">{{ old('body', $article->body) }}</textarea>
            @error('body') <div class="error">{{ $message }}</div> @enderror

            <label>Ảnh minh họa hiện tại</label>
            @if($article->image_path)
                <img src="{{ asset('storage/' . $article->image_path) }}" alt="Ảnh bài viết">
            @else
                <p>Chưa có ảnh</p>
            @endif

            <label>Thay ảnh mới (tùy chọn)</label>
            <input type="file" name="image">
            @error('image') <div class="error">{{ $message }}</div> @enderror

            <button type="submit">Cập nhật bài viết</button>
        </form>
    </div>
</body>

</html>