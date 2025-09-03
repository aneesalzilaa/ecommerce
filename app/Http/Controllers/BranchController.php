<?php
namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::all();
        return view('dashboardcomponents.showbranches', compact('branches'));
    }

    public function create()
    {
        return view('dashboardcomponents.addbranch');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
        ], [
            'name.required' => 'اسم الفرع مطلوب',
        ]);

        Branch::create($request->all());
        return redirect()->route('branches.index')->with('success', 'تم إضافة الفرع بنجاح');
    }

    public function edit($id)
    {
        $branch = Branch::findOrFail($id);
        return view('dashboardcomponents.editbranch', compact('branch'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
        ], [
            'name.required' => 'اسم الفرع مطلوب',
        ]);

        $branch = Branch::findOrFail($id);
        $branch->update($request->all());
        return redirect()->route('branches.index')->with('success', 'تم تحديث بيانات الفرع بنجاح');
    }

    public function destroy($id)
    {
        Branch::findOrFail($id)->delete();
        return redirect()->route('branches.index')->with('success', 'تم حذف الفرع');
    }
}
