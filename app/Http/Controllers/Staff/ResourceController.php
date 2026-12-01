<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Resource;

class ResourceController extends Controller
{
    public function index()
    {
        $resources = Resource::where('staff_id', Auth::id())
            ->with('schoolClass')
            ->orderBy('created_at', 'desc')
            ->get();
            
        $classes = Auth::user()->staffClasses()->get();

        return view('staff.resources.index', compact('resources', 'classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'school_class_id' => 'required|exists:school_classes,id',
            'subject' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:1000',
            'file' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,mp4|max:10240', // 10MB max
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('resources', 'public');
            $extension = $file->getClientOriginalExtension();

            Resource::create([
                'staff_id' => Auth::id(),
                'school_class_id' => $request->school_class_id,
                'title' => $request->title,
                'description' => $request->description,
                'subject' => $request->subject,
                'file_path' => $path,
                'file_type' => $extension,
            ]);

            return back()->with('status', 'Resource uploaded successfully.');
        }

        return back()->withErrors(['file' => 'Please select a file to upload.']);
    }

    public function destroy(Resource $resource)
    {
        // Ensure staff can only delete their own uploads
        if ($resource->staff_id !== Auth::id()) {
            abort(403);
        }

        if (Storage::disk('public')->exists($resource->file_path)) {
            Storage::disk('public')->delete($resource->file_path);
        }

        $resource->delete();

        return back()->with('status', 'Resource deleted successfully.');
    }
}