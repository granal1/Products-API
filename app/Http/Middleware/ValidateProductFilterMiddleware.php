<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

final class ValidateProductFilterMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $validator = Validator::make($request->all(), [
            'q' => 'nullable|string|max:255',
            'price_from' => 'nullable|numeric|min:0',
            'price_to' => 'nullable|numeric|min:0',
            'category_id' => 'nullable|integer|exists:categories,id',
            'in_stock' => 'nullable|boolean',
            'rating_from' => 'nullable|numeric|between:0,5',
            'sort' => 'nullable|string|in:price_asc,price_desc,rating_desc,newest',
            'per_page' => 'nullable|integer|between:1,100',
        ]);

        // При указании диапазона цен, проверяем, что "price_to" не менее "price_from"
        $validator->after(function ($validator) {
            $data = $validator->getData();
            if (!empty($data['price_from']) && !empty($data['price_to']) && $data['price_to'] < $data['price_from']) {
                $validator->errors()->add('price_to', 'The price to cannot be less than to price from.');
            }
        });

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        return $next($request);
    }
}
