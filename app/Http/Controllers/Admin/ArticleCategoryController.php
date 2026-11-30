<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArticleCategory;
use App\Http\Requests\Admin\ArticleCategoryRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $categories = ArticleCategory::withCount('articles')
            ->when($search, fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.article-categories.index', compact('categories', 'search'));
    }

    public function store(ArticleCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['name']);
        ArticleCategory::create($data);

        return redirect()
            ->route('admin.article-categories.index')
            ->with('success', 'Kategori artikel berhasil ditambahkan.');
    }

    public function update(ArticleCategoryRequest $request, ArticleCategory $article_category): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['name'], $article_category->id);
        $article_category->update($data);

        return redirect()
            ->route('admin.article-categories.index')
            ->with('success', 'Kategori artikel berhasil diperbarui.');
    }

    public function destroy(ArticleCategory $article_category): RedirectResponse
    {
        if ($article_category->articles()->count() > 0) {
            return redirect()
                ->route('admin.article-categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki artikel.');
        }

        $article_category->delete();

        return redirect()
            ->route('admin.article-categories.index')
            ->with('success', 'Kategori artikel berhasil dihapus.');
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            ArticleCategory::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}