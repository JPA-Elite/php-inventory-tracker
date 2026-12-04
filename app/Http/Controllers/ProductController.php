<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    /**
     * Where the submitted products are kept. Using a JSON file instead of a
     * database so the app works as soon as it is unpacked on the server.
     */
    protected $storageFile;

    protected $rules = [
        'name' => 'required|string|max:255',
        'quantity' => 'required|integer|min:0',
        'price' => 'required|numeric|min:0',
    ];

    public function __construct()
    {
        $this->storageFile = storage_path('app/data/products.json');
    }

    public function index()
    {
        return view('products.index', [
            'products' => collect($this->load()),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules);

        $products = $this->load();

        $products[] = [
            'id' => $this->nextId($products),
            'name' => $data['name'],
            'quantity' => (int) $data['quantity'],
            'price' => (float) $data['price'],
            'created_at' => now()->format('Y-m-d H:i:s'),
        ];

        if (! $this->save($products)) {
            return response()->json([
                'message' => 'The product could not be saved. Check the write permissions of storage/app/data.',
            ], 500);
        }

        return response()->json([
            'message' => 'Product saved.',
            'rows' => $this->renderRows($products),
            'count' => count($products),
        ]);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate($this->rules);

        $products = $this->load();
        $updated = false;

        foreach ($products as $index => $product) {
            if ((int) $product['id'] === (int) $id) {
                $products[$index]['name'] = $data['name'];
                $products[$index]['quantity'] = (int) $data['quantity'];
                $products[$index]['price'] = (float) $data['price'];
                $updated = true;
                break;
            }
        }

        if (! $updated) {
            return response()->json(['message' => 'Product not found.'], 404);
        }

        if (! $this->save($products)) {
            return response()->json([
                'message' => 'The changes could not be saved. Check the write permissions of storage/app/data.',
            ], 500);
        }

        return response()->json([
            'message' => 'Product updated.',
            'rows' => $this->renderRows($products),
            'count' => count($products),
        ]);
    }

    /**
     * Read the JSON file and return the products ordered by the time they
     * were submitted (oldest first, the id breaks ties).
     */
    protected function load()
    {
        if (! File::exists($this->storageFile)) {
            return [];
        }

        $contents = File::get($this->storageFile);
        $products = json_decode($contents, true);

        if (! is_array($products)) {
            return [];
        }

        usort($products, function ($a, $b) {
            $byDate = strcmp($a['created_at'], $b['created_at']);

            return $byDate === 0 ? (int) $a['id'] - (int) $b['id'] : $byDate;
        });

        return $products;
    }

    protected function save(array $products)
    {
        $directory = dirname($this->storageFile);

        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0775, true);
        }

        $json = json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        return File::put($this->storageFile, $json.PHP_EOL) !== false;
    }

    protected function nextId(array $products)
    {
        $ids = array_map(function ($product) {
            return (int) $product['id'];
        }, $products);

        return $ids ? max($ids) + 1 : 1;
    }

    protected function renderRows(array $products)
    {
        return view('products._rows', ['products' => collect($products)])->render();
    }
}
