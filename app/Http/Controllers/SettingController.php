<?php
namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        return view('settings.index');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'shop_name'=>['required','string','max:120'],
            'theme'=>['required','in:dark,light,auto'],
            'brand_color'=>['required','regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_color'=>['required','regex:/^#[0-9A-Fa-f]{6}$/'],
            'text_style'=>['required','in:Inter,Poppins,System,Serif'],
            'brightness'=>['required','integer','min:70','max:130'],
            'receipt_width'=>['required','in:80mm,58mm,A5'],
            'currency'=>['required','string','max:8'],
        ]);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key'=>$key], ['value'=>$value, 'group'=>in_array($key, ['theme','brand_color','accent_color','text_style','brightness'], true) ? 'appearance' : 'business']);
        }

        return back()->with('success','System settings updated.');
    }
}
