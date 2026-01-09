<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    public function edit()
    {
        $about = About::first();
        return view('admin.about.edit', compact('about'));
    }

    public function update(Request $request)
    {
        $about = About::first();

        $data = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'vision' => 'nullable',
            'mission' => 'nullable',
            'email' => 'nullable',
            'phone' => 'nullable',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($request->hasFile('image')) {

            if ($about->image && Storage::disk('public')->exists($about->image)) {
                Storage::disk('public')->delete($about->image);
            }

            $data['image'] = $request->file('image')->store('about', 'public');
        }

        $about->update($data);

        return redirect()->back()->with('success', 'About Us berhasil diperbarui');
    }
}
