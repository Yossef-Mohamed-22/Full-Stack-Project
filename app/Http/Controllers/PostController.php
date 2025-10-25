<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = DB::table('categories')->get();

        $posts = DB::table('posts')
            ->join('categories', 'posts.category_id', '=', 'categories.id')
            ->select('posts.*', 'categories.name as category_name')
            ->get();

        return view('posts.index', compact('categories', 'posts'));
    }



    public function About()
    {
        return view('posts.about');
    }


    /**
     * Show the form for creating a new resource.
     */
public function create() {
      $categories = DB::table('categories')->get();;
    return view('posts.create', compact('categories'));
}


    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'titel' => 'required|numeric',
        'body' => 'required|string',
        'category_id' => 'required|exists:categories,id',
        'image' => 'nullable|image|mimes:jpeg,jpg,png,gif,svg,webp,bmp|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')->store('posts', 'public');
    }

    DB::table('posts')->insert([
        'name'        => $validated['name'],
        'titel'       => $validated['titel'],
        'body'        => $validated['body'],
        'category_id' => $validated['category_id'],
        'image'       => $validated['image'] ?? null,
        'created_at'  => now(),
        'updated_at'  => now(),
    ]);

    return redirect()->route('index');
}


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = DB::table('posts')->where('id', $id)->first();
        return view('posts.edit', ['data' => $data],);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'titel' => 'required|numeric',
            'body'  => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif,svg,webp,bmp|max:2048',
        ]);

        $updateData = [
            'name'  => $request->name,
            'titel' => $request->titel,
            'body'  => $request->body,
            'updated_at' => now(),
        ];

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('uploads', 'public');
            $updateData['image'] = $path;
        }

        DB::table('posts')->where('id', $id)->update($updateData);

        return redirect()->route('index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        DB::table('posts')->where('id', $id)->delete();
        return redirect()->route('index');
    }
}
