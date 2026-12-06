<?php
namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\StaffTask;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(): View
    {
        $staff = Staff::withCount('tasks')->latest()->paginate(10);
        $tasks = StaffTask::with('staff')->orderBy('start_date')->limit(20)->get();
        return view('staff.index', compact('staff', 'tasks'));
    }
    public function create(): View { return view('staff.form', ['staffMember' => new Staff()]); }
    public function store(Request $request): RedirectResponse { Staff::create($this->validated($request)); return redirect()->route('staff.index')->with('success','Staff member saved.'); }
    public function edit(Staff $staff): View { return view('staff.form', ['staffMember' => $staff]); }
    public function update(Request $request, Staff $staff): RedirectResponse { $staff->update($this->validated($request)); return redirect()->route('staff.index')->with('success','Staff member updated.'); }
    public function destroy(Staff $staff): RedirectResponse { $staff->delete(); return back()->with('success','Staff member removed.'); }
    public function storeTask(Request $request): RedirectResponse
    {
        StaffTask::create($request->validate([
            'staff_id'=>['required','exists:staff,id'], 'title'=>['required','string','max:150'], 'department'=>['required','string','max:80'], 'start_date'=>['required','date'], 'end_date'=>['required','date','after_or_equal:start_date'], 'status'=>['required','in:planned,in_progress,completed'], 'priority'=>['required','in:low,medium,high'], 'notes'=>['nullable','string','max:255']
        ]));
        return back()->with('success','Task added to Gantt schedule.');
    }
    private function validated(Request $request): array
    {
        return $request->validate([
            'name'=>['required','string','max:120'], 'role'=>['required','string','max:80'], 'phone'=>['nullable','string','max:40'], 'email'=>['nullable','email','max:120'], 'shift_start'=>['nullable','date_format:H:i'], 'shift_end'=>['nullable','date_format:H:i'], 'salary'=>['nullable','numeric','min:0'], 'status'=>['required','in:active,on_leave,inactive']
        ]);
    }
}
