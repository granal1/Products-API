<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Http\Request;

final class ProductService
{
    public function getFilteredProducts(Request $request): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = Product::query();

        // Поиск по названию
        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->input('q') . '%');
        }

        // Фильтр по цене
        if ($request->filled('price_from')) {
            $query->where('price', '>=', $request->input('price_from'));
        }
        if ($request->filled('price_to')) {
            $query->where('price', '<=', $request->input('price_to'));
        }

        // Фильтр по категории
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        // Фильтр по наличию
        if ($request->filled('in_stock')) {
            $query->where('in_stock', filter_var($request->input('in_stock'), FILTER_VALIDATE_BOOLEAN));
        }

        // Фильтр по рейтингу
        if ($request->filled('rating_from')) {
            $query->where('rating', '>=', $request->input('rating_from'));
        }

        // Сортировка
        $sort = $request->input('sort');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'rating_desc':
                $query->orderBy('rating', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('id', 'desc'); // сортировка по умолчанию
        }

        // Пагинация
        $perPage = $request->input('per_page', 20);
        return $query->with('category')->paginate($perPage);
    }
}
