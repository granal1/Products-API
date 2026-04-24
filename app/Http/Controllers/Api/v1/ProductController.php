<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Services\ProductService;
use Illuminate\Http\Request;

/**
 * @group Products
 * @subgroup Filtering
 * @subgroupDescription Get filtered products with optional parameters and sorting.
 */
final class ProductController extends Controller
{
    private ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }
    /**
     * Get filtered products
     * 
     * Retrieve a list of products with optional filtering by category, price range, and availability.
     * 
     * @queryParam q string Optional. Filter by category name. Example: Laptop
     * @queryParam category id Optional. Filter by category id. Example: 1
     * @queryParam price_from number Optional. Minimum price. Example: 100
     * @queryParam price_to number Optional. Maximum price. Example: 1000
     * @queryParam in_stock boolean Optional. Filter by stock availability. Example: true
     * @queryParam rating_from float Optional. Minimum rating (0-5). Example: 4
     * @queryParam sort string Optional. Sort order. One of: price_asc, price_desc, rating_desc, newest. Example: price_desc
     * 
     * @response {
     *   "current_page": 1,
     *   "data": [
     *     {
     *       "id": 1,
     *       "name": "Laptop",
     *       "price": 999.99,
     *       "category_id": 2,
     *       "in_stock": 1,
     *       "rating": 4,
     *       "created_at": "2026-04-24T00:00:00.000000Z",
     *       "updated_at": "2026-04-24T00:00:00.000000Z"
     *       "category": {
     *          "id": 2,
     *          "name": "Electronics",
     *          "created_at": "2026-04-24T00:00:00.000000Z",
     *          "updated_at": "2026-04-24T00:00:00.000000Z"
     *       }
     *     }
     *   ],
     *   "first_page_url": "http://localhost/api/v1/products?page=1",
     *   "from": 1,
     *   "last_page": 1,
     *   "last_page_url": "http://localhost/api/v1/products?page=1",
     *   "links": [
     *       {
     *           "url": null,
     *           "label": "&laquo; Previous",
     *           "page": null,
     *           "active": false
     *       },
     *       {
     *           "url": "http://localhost/api/v1/products?page=1",
     *           "label": "1",
     *           "page": 1,
     *          "active": true
     *       },
     *       {
     *           "url": null,
     *           "label": "Next &raquo;",
     *           "page": null,
     *           "active": false
     *       }
     *   ],
     *   "next_page_url": null,
     *   "path": "http://localhost/api/v1/products",
     *   "per_page": 20,
     *   "prev_page_url": null,
     *   "to": 1,
     *   "total": 1
     * }
     */
    public function index(Request $request)
    {
        $products = $this->productService->getFilteredProducts($request);

        return response()->json($products);
    }
}
