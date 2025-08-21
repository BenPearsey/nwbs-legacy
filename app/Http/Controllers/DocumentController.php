<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\User;

class DocumentController extends Controller
{
    // Show documents for a specific agent
    public function indexForAgent()
{
    $agentId = auth()->id(); // Get the currently authenticated user's ID
    $documents = Document::where('agent_id', $agentId)->get(); // Fetch documents for this agent
    return view('agent.documents', compact('documents'));
}


    // Admin view to manage documents
   public function indexForAdmin()
{
    $agents = User::where('role', 'agent')->get();
    $documents = Document::with('agent')->get(); // Eager load the agent relationship
    return view('admin.documents', compact('documents', 'agents'));
}


    // Admin upload documents for a specific agent
    public function upload(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'agent_id'    => 'required|exists:users,id',
            'file'        => 'required|file|max:10240', // 10MB
        ]);

        $file = $request->file('file');
        $path = $file->store('agent_documents', 'public');

        Document::create([
            'agent_id'    => $validated['agent_id'],
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'file_path'   => $path,
            'uploaded_by' => auth()->user()->id,
        ]);

        return redirect()->back()->with('success', 'Document uploaded successfully.');
    }

    // Delete a document
    public function delete($id)
    {
        $document = Document::findOrFail($id);
        $document->delete();

        return redirect()->back()->with('success', 'Document deleted successfully.');
    }
}
