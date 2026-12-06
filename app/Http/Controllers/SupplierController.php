<?php
namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(): View { return view('suppliers.index', ['suppliers' => Supplier::latest()->paginate(12)]); }
    public function create(): View { return view('suppliers.form', ['supplier' => new Supplier()]); }
    public function store(Request $request): RedirectResponse { Supplier::create($this->validated($request)); return redirect()->route('suppliers.index')->with('success','Supplier saved.'); }
    public function edit(Supplier $supplier): View { return view('suppliers.form', compact('supplier')); }
    public function update(Request $request, Supplier $supplier): RedirectResponse { $supplier->update($this->validated($request)); return redirect()->route('suppliers.index')->with('success','Supplier updated.'); }
    public function destroy(Supplier $supplier): RedirectResponse { $supplier->delete(); return back()->with('success','Supplier removed.'); }
    private function validated(Request $request): array
    {
        return $request->validate([
            'name'=>['required','string','max:120'], 'contact_person'=>['nullable','string','max:120'], 'phone'=>['nullable','string','max:40'], 'email'=>['nullable','email','max:120'], 'address'=>['nullable','string','max:255'], 'status'=>['required','in:active,inactive']
        ]);
    }
}
