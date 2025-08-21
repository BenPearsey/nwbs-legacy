<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MarketingMaterial;

class MarketingMaterialController extends Controller
{
    // Method for agents to view marketing materials
    public function indexForAgents()
    {
        $materials = MarketingMaterial::all(); // Fetch all materials
        return view('agent.marketing.index', compact('materials'));
    }

    // Method for admins to manage marketing materials
    public function indexForAdmins()
    {
        $materials = MarketingMaterial::all(); // Fetch all materials
        return view('admin.marketing.index', compact('materials'));
    }

    // Admins can upload marketing material
    public function upload(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'file'        => 'required|file',
            'folder'      => 'nullable|string',
        ]);

        $file = $request->file('file');
        $path = $file->store('marketing_materials', 'public');

        MarketingMaterial::create([
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'file_path'   => $path,
            'file_type'   => $file->getClientOriginalExtension(),
            'folder'      => $validated['folder'],
            'uploaded_by' => auth()->user()->id,
        ]);

        return redirect()->back()->with('success', 'Marketing material uploaded successfully.');
    }

    // Admins can delete marketing material
    public function delete($id)
    {
        $material = MarketingMaterial::findOrFail($id);
        $material->delete();

        return redirect()->back()->with('success', 'Marketing material deleted successfully.');
    }
}
