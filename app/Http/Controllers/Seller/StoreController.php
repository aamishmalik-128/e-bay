<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $store = $user->store;
        return view('seller.store.edit', compact('store'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $store = $user->store;

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'policy' => 'nullable|string',
            'operating_hours' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $data = [
            'name' => $request->name,
            'description' => $request->description,
            'policy' => $request->policy,
            'operating_hours' => $request->operating_hours ? ['schedule' => $request->operating_hours] : null,
        ];

        // Ensure unique slug
        if (!$store || $store->name !== $request->name) {
            $baseSlug = Str::slug($request->name);
            $slug = $baseSlug;
            $count = 1;
            while (Store::where('slug', $slug)->where('id', '!=', $store->id ?? 0)->exists()) {
                $slug = $baseSlug . '-' . $count++;
            }
            $data['slug'] = $slug;
        }

        // Handle Logo Upload
        if ($request->hasFile('logo')) {
            if ($store && $store->logo) {
                Storage::disk('public')->delete($store->logo);
            }
            $data['logo'] = $request->file('logo')->store('stores/logos', 'public');
        }

        // Handle Banner Upload
        if ($request->hasFile('banner')) {
            if ($store && $store->banner) {
                Storage::disk('public')->delete($store->banner);
            }
            $data['banner'] = $request->file('banner')->store('stores/banners', 'public');
        }

        if ($store) {
            $store->update($data);
            $message = 'Store profile updated successfully!';
        } else {
            $data['user_id'] = $user->id;
            $data['status'] = 'pending';
            $store = Store::create($data);
            $message = 'Store registered successfully! Your store is currently under admin review.';
        }

        return redirect()->route('seller.dashboard')->with('success', $message);
    }
}

