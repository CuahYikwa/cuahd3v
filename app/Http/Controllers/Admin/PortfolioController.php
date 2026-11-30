<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PortfolioRequest;
use App\Models\Category;
use App\Models\Portfolio;
use App\Models\PortfolioImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $categoryId = $request->query('category_id');
        $status = $request->query('status');

        $portfolios = Portfolio::with(['category'])
            ->withCount('images')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('client_name', 'like', "%{$search}%")
                        ->orWhere('technologies', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderByDesc('is_featured')
            ->orderByDesc('project_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('sort_order')->get();

        return view('admin.portfolios.index', compact(
            'portfolios',
            'categories',
            'search',
            'categoryId',
            'status'
        ));
    }

    public function create(): View
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();

        return view('admin.portfolios.create', compact('categories'));
    }

    public function store(PortfolioRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['title']);
        $data['is_featured'] = $request->boolean('is_featured');

        unset($data['images']);

        DB::transaction(function () use ($request, &$data) {
            if ($request->hasFile('thumbnail')) {
                $data['thumbnail'] = $request->file('thumbnail')->store('portfolios/thumbnails', 'public');
            }

            $portfolio = Portfolio::create($data);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $imageFile) {
                    $path = $imageFile->store('portfolios/gallery', 'public');
                    $portfolio->images()->create([
                        'image_path' => $path,
                        'sort_order' => $index + 1,
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Proyek portofolio berhasil ditambahkan.');
    }

    public function edit(Portfolio $portfolio): View
    {
        $portfolio->load('images');
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.portfolios.edit', compact('portfolio', 'categories'));
    }

    public function update(PortfolioRequest $request, Portfolio $portfolio): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['title'], $portfolio->id);
        $data['is_featured'] = $request->boolean('is_featured');

        unset($data['images']);

        DB::transaction(function () use ($request, $portfolio, &$data) {
            if ($request->hasFile('thumbnail')) {
                if ($portfolio->thumbnail && Storage::disk('public')->exists($portfolio->thumbnail)) {
                    Storage::disk('public')->delete($portfolio->thumbnail);
                }
                $data['thumbnail'] = $request->file('thumbnail')->store('portfolios/thumbnails', 'public');
            }

            $portfolio->update($data);

            if ($request->hasFile('images')) {
                $lastOrder = $portfolio->images()->max('sort_order') ?? 0;

                foreach ($request->file('images') as $index => $imageFile) {
                    $path = $imageFile->store('portfolios/gallery', 'public');
                    $portfolio->images()->create([
                        'image_path' => $path,
                        'sort_order' => $lastOrder + $index + 1,
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Data proyek portofolio berhasil diperbarui.');
    }

    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        $portfolio->load('images');

        if ($portfolio->thumbnail && Storage::disk('public')->exists($portfolio->thumbnail)) {
            Storage::disk('public')->delete($portfolio->thumbnail);
        }

        foreach ($portfolio->images as $img) {
            if ($img->image_path && Storage::disk('public')->exists($img->image_path)) {
                Storage::disk('public')->delete($img->image_path);
            }
        }

        $portfolio->delete();

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Proyek portofolio beserta seluruh gambarnya berhasil dihapus.');
    }

    public function destroyImage(Portfolio $portfolio, PortfolioImage $image): RedirectResponse
    {
        if ($image->portfolio_id !== $portfolio->id) {
            abort(403, 'Gambar tidak sesuai dengan proyek.');
        }

        if ($image->image_path && Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }

        $image->delete();

        return back()->with('success', 'Gambar galeri proyek berhasil dihapus.');
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Portfolio::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}