<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Products::all();
        return view('dashboard', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:4',
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:png,jpg|max:2048',
        ]);

        $image_name = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $image_name = time() . '_' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $image_name);
        }

        Products::create([
            'name' => $request->name,
            'price' => $request->price,
            'image' => $image_name
        ]);

        return redirect()->route('dashboardShow')->with('success', 'Product uploaded successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Products $products)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Products $products)
    {
        return view('edit', compact('products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Products $products)
    {
        $request->validate([
            'name' => 'required|string|min:4',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:png,jpg|max:2048',
        ]);
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $image_name = time() . '_' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $image_name);
            $products->image = $image_name;
        }
        $products->name = $request->name;
        $products->price = $request->price;
        $products->save();
        return redirect()->route('dashboardShow')->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Products $products)
    {
        $products->delete();
        return redirect()->route('dashboardShow')->with('success', 'Product deleted successfully!');
    }
}
