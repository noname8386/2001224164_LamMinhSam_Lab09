<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArticleRequest;
use App\Models\Article;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // cần có
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;

class ArticleController extends Controller
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
    // Hiển thị danh sách bài viết
    public function index()
    {
        $articles = Article::latest()->get();
        return view('articles.index', compact('articles'));
    }

    // Hiển thị form tạo bài viết
    public function create()
    {
        return view('articles.create');
    }

    // Xử lý lưu bài viết mới
    public function store(StoreArticleRequest $request)
    {

        // Lấy dữ liệu hợp lệ
        $data = $request->validated();

        // Nếu có file ảnh thì lưu
        if ($request->hasFile('image')) {
            // Lưu file vào storage/app/public/articles
            $path = $request->file('image')->store('articles', 'public');
            $data['image_path'] = $path; // gán đường dẫn lưu vào DB
        }


        // (Tùy chọn) gán tác giả nếu có đăng nhập
        if (auth()->check()) {
            $data['user_id'] = auth()->id();
        }

        // Tạo bài viết với đầy đủ dữ liệu
        Article::create($data);

        return redirect()->route('articles.index')
            ->with('success', 'Tạo bài viết thành công!');
    }

    // Hiển thị chi tiết 1 bài viết
    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    // Hiển thị form sửa bài viết
    public function edit(Article $article)
    {
        $this->authorize('update', $article);
        return view('articles.edit', compact('article'));
    }

    // Cập nhật bài viết
    public function update(StoreArticleRequest $request, Article $article)
    {
        // Kiểm tra quyền: chỉ tác giả mới được cập nhật
        $this->authorize('update', $article);

        // Cập nhật bài viết với dữ liệu hợp lệ
        $article->update($request->validated());
        return redirect()->route('articles.index')
            ->with('success', 'Cập nhật thành công!');
    }

    // Xóa bài viết
    public function destroy(Article $article)
    {
        $this->authorize('delete', $article);
        $article->delete();
        return redirect()->route('articles.index')
            ->with('success', 'Đã xóa bài viết!');
    }
}
