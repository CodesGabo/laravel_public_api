<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\MovementsResource;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Movement;
use App\Models\Product;
use App\Services\ApiResponse;
use Illuminate\Http\Request;
use Symfony\Component\Console\Tester\ApplicationTester;

class MainController extends Controller
{
    public function status()
    {
        return ApiResponse::sucess([
            'currentStatusString' => 'Api is Runnig',
            'serverDate' => now()->toDateString(),
            'serverTime' => now()->toTimeString(),
            'serverTimestamp' => now()->timestamp,
            'serverTimezone' => now()->timezoneName,
            'apiVersion' => 'v1'
        ]);
    }

    public function listCategories() // Para pegar todos os produtos e categorias eu simplismente peguei o método all e adicionei passei o model pois o model é quem fala com o banco.
    // $categories = Category::all(['id', 'name', 'description']);
    {
        $perPage = request()->get('per_page',15); // 15 valores por página 
        $categories = Category::paginate($perPage);

        return ApiResponse::sucess([
            'categories' => CategoryResource::collection($categories),
            'pagination' => [
                'current_page' => $categories->currentPage(),
                'last_page' => $categories->lastPage(),
                'per_page' => $categories->perPage(),
                'total' => $categories->total(),
            ]
        ]);
    }

    public function listProducts()
    {
        $perPage = request()->get('per_page',15);
        $products = Product::with('category')->paginate($perPage);

        return ApiResponse::sucess([
            'products' => ProductResource::collection($products),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ]
        ]);
    }

    public function listMovements()
    {
        $perPage = request()->get('per_page',15);
        $movements = Movement::with('product.category')->paginate($perPage);

        return ApiResponse::sucess([
            'movement' => MovementsResource::collection($movements),
             'pagination' => [
                'current_page' => $movements->currentPage(),
                'last_page' => $movements->lastPage(),
                'per_page' => $movements->perPage(),
                'total' => $movements->total(),
            ]
        ]);
    }

    public function getCategory ($id)
    {
        $category = Category::find($id);

        if(!$category) {
            return ApiResponse::error("Category with ID {$id} not found ", 404);
        }

        return ApiResponse::sucess([
            'category' => new CategoryResource($category)
        ]);
        
    }

    public function getProducts($id)
    {
         $product = Category::find($id);
    
         if(!$product) {
            return ApiResponse::error("product with ID {$id} not found ", 404);
        }

        return ApiResponse::sucess([
            'product' => new CategoryResource($product)
        ]);

    }

    public function getProductsByCategory($id)
    {

        $category = Category::find($id);

        if(!$category){ 
            return ApiResponse::error('Category with ID ${id} not found',404);
        }

        $products = Product::where('category_id', $id)
        ->get()
        ->toResourceCollection(ProductResource::class)
        ->resolve();
       
        $products = array_map(function($product){
            unset($product['category']);
            return $product;
        },$products);

        return ApiResponse::sucess([
            'category' => new CategoryResource($category),
            'products' => $products,
            'totalProducts' => count($products),
        ]);
    }

    public function CreateCategory(Request $request)
    {
        $validateData = $request->validate([
            'name' => 'required|string|max:50|unique:categories,name',
            'description'=> 'nullable|string',
        ]);

        $category = Category::create($validateData);

        return ApiResponse::sucess(
             new CategoryResource($category),
            'Category created successfully',
            201,
        );
    }

    public function CreateProduct (Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:50|unique:products,name',
            'description'=> 'nullable|string', 
            'category_id' =>  'required|exists:categories,id',
        ]);

        $product = Product::create($data);
        
        return ApiResponse::sucess(
             new CategoryResource($product),
            'product created successfully',
            201,
        );
    }

    public function CreateMovements(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'=> 'required|integer|min:1', 
            'movement_type' => 'required|in:in,out'
        ]);

        $movement = Movement::create($data);
        
        return ApiResponse::sucess(
             new MovementsResource($movement),
            'Movement created successfully',
            201
        );
    }

    public function updateCategory (Request $request, $id) 
    {
        $category = Category::find($id);
        if(!$category){
            return ApiResponse::error("Category with id {$id} not found",404);
        }

        $data = $request->validate([
            'name' => 'required|string|max:50|unique:categories,name,' .$id,
            'description'=> 'nullable|string',
        ]);

        $category->update($data);
        return ApiResponse::sucess(
            new CategoryResource($category),
            "Category updated successfuly",
        );
    }
    public function updateProduct (Request $request, $id) 
    {
        $product = Product::find($id);
        if(!$product){
            return ApiResponse::error("Product with id {$id} not found",404);
        }

        $data = $request->validate([
            'name' => 'required|string|max:50|unique:products,name,' .$id,
            'description'=> 'nullable|string',
            'category_id' => 'required|exists:categories,id'
        ]);

        $product->update($data);
        return ApiResponse::sucess(
            new CategoryResource($product),
            "Product updated successfuly",
        );
    }

     public function updateMovements (Request $request, $id) 
    {
        $movement = Movement::find($id);

        if(!$movement){
            return ApiResponse::error(" Movement with id {$id} not found",404);
        }

       $data = $request->validate([
            'product_id' => 'integer|exists:products,id',
            'quantity'=> 'integer|integer|min:1', 
            'movement_type' => 'in:in,out'
        ]);

        $movement->update($data);
        return ApiResponse::sucess(
            new MovementsResource($movement),
            " updated successfuly",
        );
    }

    public function deleteMovement(Request $request, $id){
        $movement = Movement::find($id);

        if(!$movement){
            return ApiResponse::error(" Movement with id {$id} not found",404);
        }

        $movement->delete();
        
        return ApiResponse::sucess(
            [],
            "Movement deleted Sucessfully"
        );

    }

    public function deleteProduct(Request $request, $id){
        $product = Product::find($id);

        if(!$product){
            return ApiResponse::error(" Product with id {$id} not found",404);
        }

        $product->delete();

        return ApiResponse::sucess(
            [],
            "product deleted Sucessfully"
        );

    }

    public function deleteCategory(Request $request, $id){
        $category = Category::find($id);

        if(!$category){
            return ApiResponse::error(" Category with id {$id} not found",404);
        }

        $category->delete();

        return ApiResponse::sucess(
            [],
            "Category deleted Sucessfully"
        );

    }
    
}
