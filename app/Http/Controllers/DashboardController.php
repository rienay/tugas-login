<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting; 
use Illuminate\Support\Facades\Storage; 

class DashboardController extends Controller
{
    public function uploadBackground(Request $request)
    {
        $request->validate([
            'background_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('background_image')) {
            $setting = Setting::where('key', 'login_bg')->first();

            if ($setting && $setting->value && Storage::disk('public')->exists($setting->value)) {
                Storage::disk('public')->delete($setting->value);
            }

            $path = $request->file('background_image')->store('backgrounds', 'public');

            Setting::updateOrCreate(
                ['key' => 'login_bg'],
                ['value' => $path]
            );

            return back()->with('success', 'Background login berhasil diperbarui!');
        }

        return back()->withErrors(['background_image' => 'Gagal mengunggah gambar.']);
    }
}