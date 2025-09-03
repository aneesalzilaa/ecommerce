<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Section;
class SectionController extends Controller
{

    public function index()
    {
        $sections = Section::latest()->get();
        return view('dashboardcomponents.showsections', compact('sections'));
    }

    public function addindex()
    {
        return view('dashboardcomponents.addsection');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:sections,name',
        ]);

        Section::create([
            'name' => $request->name,
        ]);

        return redirect()->route('section.index')->with('success', 'تم إضافة القسم بنجاح');
    }

    /**
     * عرض نموذج تعديل القسم.
     */
    public function edit($id)
    {
        $section = Section::findOrFail($id);
        $sections = Section::latest()->get(); // نعيد الأقسام أيضاً لعرضها في نفس الصفحة

        return view('dashboardcomponents.editsection', compact('section', 'sections'));
    }

    /**
     * تحديث بيانات القسم.
     */
    public function update(Request $request, $id)
    {
        $section = Section::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:sections,name,' . $section->id,
        ]);

        $section->update([
            'name' => $request->name,
        ]);

        return redirect()->route('section.index')->with('success', 'تم تعديل القسم بنجاح');
    }

    /**
     * حذف القسم.
     */
    public function destroy($id)
    {
        $section = Section::findOrFail($id);
        $section->delete();

        return redirect()->route('section.index')->with('success', 'تم حذف القسم بنجاح');
    }
}
