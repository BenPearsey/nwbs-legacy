<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Training;
use Illuminate\Support\Facades\Storage;
use App\Helpers\RoleHelper;
use App\Models\TrainingCategory;


class TrainingController extends Controller
{
    /**
     * Admin view: Manage training materials.
     */
    public function indexForAdmins()
    {
        // Ensure only admins can access this page.
        if (!RoleHelper::isAdmin()) {
            return redirect('/home')->with('error', 'Unauthorized access.');
        }

        // Retrieve all training materials for admin.
       $trainings = Training::where('role_access', 'admin')->get();
$categories = \App\Models\TrainingCategory::where('role_access', 'admin')->get();
return view('admin.trainings.manage', compact('trainings', 'categories'));
    }

    /**
     * Admin: Upload a new training material.
     */
 public function upload(Request $request)
{
    if (!RoleHelper::isAdmin()) {
        return redirect('/home')->with('error', 'Unauthorized access.');
    }

    $mediaType = $request->input('media_type', 'file'); // default to file

    if ($mediaType === 'video') {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'video_url'   => 'required|url',
            'category_id' => 'required|exists:training_categories,id',
        ]);

        $data = [
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'media_type'  => 'video',
            'video_url'   => $validated['video_url'],
            'role_access' => 'admin',
            'category_id' => $validated['category_id'],
        ];
    } else {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'file'        => 'required|file',
            'category_id' => 'required|exists:training_categories,id',
        ]);

        $file = $request->file('file');
        $path = $file->store('training_materials', 'public');

        $data = [
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'media_type'  => 'file',
            'file_path'   => $path,
            'role_access' => 'admin',
            'category_id' => $validated['category_id'],
        ];
    }

    Training::create($data);

    return redirect()->back()->with('success', 'Training material uploaded successfully.');
}



    /**
     * Admin: Delete a training material.
     */
   public function delete($id)
{
    if (!RoleHelper::isAdmin()) {
        return redirect('/home')->with('error', 'Unauthorized access.');
    }

    $training = Training::findOrFail($id);

    // Only attempt to delete file if this is a file training and file_path is not null.
    if ($training->media_type === 'file' && $training->file_path !== null) {
        if (Storage::disk('public')->exists($training->file_path)) {
            Storage::disk('public')->delete($training->file_path);
        }
    }
    
    $training->delete();

    return redirect()->back()->with('success', 'Training material deleted successfully.');
}


    /**
     * Agent view: Display training materials.
     */
   public function indexForAgents()
{
    if (!RoleHelper::isAgent()) {
        return redirect('/home')->with('error', 'Unauthorized access.');
    }

    // Retrieve training categories with their trainings
    $categories = TrainingCategory::with('trainings')->where('role_access', 'admin')->get();

    return view('agent.trainings', compact('categories'));
}

public function showVideo($id)
{
    // Ensure only agents can access this method.
    if (!RoleHelper::isAgent()) {
        return redirect('/home')->with('error', 'Unauthorized access.');
    }
    
    // Retrieve the training record or fail.
    $training = Training::findOrFail($id);

    // Check that the training is a video training.
    if ($training->media_type !== 'video') {
        return redirect()->back()->with('error', 'Training is not a video.');
    }

    // Extract the YouTube video ID from the URL.
    preg_match('/[\\?\\&]v=([^\\?\\&]+)/', $training->video_url, $matches);
    $videoId = $matches[1] ?? null;

    return view('agent.trainings.video', compact('training', 'videoId'));
}

}