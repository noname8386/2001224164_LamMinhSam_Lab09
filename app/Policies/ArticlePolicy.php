<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Article;

class ArticlePolicy
{
    public function viewAny(?User $user): bool
    {
        return true; // ai cũng xem được danh sách
    }

    public function view(?User $user, Article $article): bool
    {
        return true; // ai cũng xem được chi tiết
    }

    public function create(User $user): bool
    {
        // chỉ cần đăng nhập là được tạo
        return $user !== null;
    }

    public function update(User $user, Article $article): bool
    {
        // chỉ tác giả mới sửa được
        return $article->user_id === $user->id;
    }

    public function delete(User $user, Article $article): bool
    {
        return $article->user_id === $user->id;
    }
}
