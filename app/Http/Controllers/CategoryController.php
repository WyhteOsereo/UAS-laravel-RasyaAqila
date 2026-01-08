<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CategoryController extends Controller
{
    private string $api = 'http://127.0.0.1:8000/api/categories';

    public function index(Request $request)
    {
        $response = Http::get($this->api, [
            'search' => $request->search
        ]);

        $categories = $response->json('data') ?? [];

        return view('category.index', [
            'categories' => $categories,
            'editCategory' => null
        ]);
    }

    public function store(Request $request)
    {
        Http::post($this->api, $request->only('name', 'description'));

        return redirect('/category')->with('success', 'Category berhasil ditambahkan');
    }

    public function edit($id)
    {
        $categories = Http::get($this->api)->json('data') ?? [];
        $editCategory = Http::get($this->api.'/'.$id)->json('data');

        return view('category.index', compact('categories', 'editCategory'));
    }

    public function update(Request $request, $id)
    {
        Http::put($this->api.'/'.$id, $request->only('name', 'description'));

        return redirect('/category')->with('success', 'Category berhasil diupdate');
    }

    public function destroy($id)
    {
        Http::delete($this->api.'/'.$id);

        return redirect('/category')->with('success', 'Category berhasil dihapus');
    }
}
