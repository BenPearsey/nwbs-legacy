<?php

// app/Http/Controllers/ContractController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contract;
use Illuminate\Support\Facades\Storage;

class ContractController extends Controller
{
    // Store contract file
    public function store(Request $request)
    {
        // Validate the file upload
        $request->validate([
            'document' => 'required|mimes:pdf,jpeg,png,jpg,docx|max:10240',  // Example validation
        ]);

        // Store the file in the 'contracts' directory in public storage
        $filePath = $request->file('document')->store('contracts', 'public');

        // Store file information in the database
        Contract::create([
            'agent_id' => auth()->id(),  // You might want to get the agent ID dynamically
            'document_type' => $request->document_type, // E.g., 'W9', 'Direct Deposit'
            'file_path' => $filePath,
        ]);

        return back()->with('success', 'Contract uploaded successfully');
    }
}
