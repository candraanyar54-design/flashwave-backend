<?php

namespace App\Http\Controllers\Admin;

use App\Models\Slider;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    /**
     * index
     *
     * @return void
     */
    public function index()
    {
        $sliders = Slider::latest()->paginate(5);
        return view('admin.slider.index', compact('sliders'));
    }
    
    /**
     * store
     *
     * @param  mixed $request
     * @return void
     */
    public function store(Request $request)
{
    $request->validate([
        'image' => 'required|mimes:jpeg,jpg,png,webp,svg|max:5000',
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'link'  => 'required|string'
    ]);

    $image = $request->file('image');
    $image->storeAs('sliders', $image->hashName(), 'public');

    $slider = Slider::create([
        'image'       => $image->hashName(),
        'title'       => $request->title,
        'description' => $request->description,
        'link'        => $request->link
    ]);

    return $slider
        ? redirect()->route('admin.slider.index')->with(['success' => 'Data Berhasil Disimpan!'])
        : redirect()->route('admin.slider.index')->with(['error' => 'Data Gagal Disimpan!']);
}

public function edit($id)
{
    $slider = Slider::findOrFail($id);
    return view('admin.slider.edit', compact('slider'));
}

public function update(Request $request, $id)
{
    $slider = Slider::findOrFail($id);

    $request->validate([
        'image' => 'nullable|mimes:jpeg,jpg,png,webp,svg|max:5000',
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'link'  => 'required|string'
    ]);

    // jika user upload gambar baru
    if ($request->hasFile('image')) {
        // hapus gambar lama
        \Storage::disk('public')->delete('sliders/' . basename($slider->image));

        // upload baru
        $image = $request->file('image');
        $image->storeAs('sliders', $image->hashName(), 'public');

        $slider->update([
            'image'       => $image->hashName(),
            'title'       => $request->title,
            'description' => $request->description,
            'link'        => $request->link
        ]);
    } else {
        // jika tidak ada gambar baru
        $slider->update([
            'title'       => $request->title,
            'description' => $request->description,
            'link'        => $request->link
        ]);
    }

    return redirect()->route('admin.slider.index')->with(['success' => 'Data Berhasil Diperbarui!']);
}

    
    /**
     * destroy
     *
     * @param  mixed $id
     * @return void
     */
    public function destroy($id)
    {
        $slider = Slider::findOrFail($id);
        $image = Storage::disk('public')->delete('sliders/'.basename($slider->image));
        $slider->delete();

        if($slider){
            return response()->json([
                'status' => 'success'
            ]);
        }else{
            return response()->json([
                'status' => 'error'
            ]);
        }
    }
}