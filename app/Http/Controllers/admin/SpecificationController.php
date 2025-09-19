<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Specification;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SpecificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:specification-list|specification-create|specification-edit|specification-delete', ['only' => ['index', 'store']]);
        $this->middleware('permission:specification-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:specification-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:specification-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        if($request->ajax()){
            $query = Specification::query()->with(['project', 'uploadedBy']);
            $user = Auth::user();
            $isAdmin = $user && $user->hasRole('Admin');
            
            if (!$isAdmin) {
                $query->where('uploaded_by', Auth::id());
            }
            
            if($request['search'] != ""){
                $query->where('original_filename', 'like', '%'. $request['search'] .'%');
            }
            if($request['project_id'] != "All"){
                $query->where('project_id', $request['project_id']);
            }
            $models = $query->orderByDesc('id')->paginate(10);
            return (string) view('admin.specifications.search-results', compact('models'));
        }
        
        // Check if this is the search route
        $isSearchRoute = $request->route()->getName() === 'specification.search';
        $page_title = $isSearchRoute ? 'Search Specifications' : 'All Specifications';
        $models = Specification::with(['project', 'uploadedBy'])->orderByDesc('id')->paginate(10);
        $projects = Project::orderByDesc('id')->get();
        
        if ($isSearchRoute) {
            return view('admin.specifications.search', compact("models", "projects", "page_title"));
        }
        
        return view('admin.specifications.index', compact("models", "projects", "page_title"));
    }


    public function create()
    {
        $projects = Project::orderByDesc('id')->get();
        $page_title = 'Upload Specification';
        return view('admin.specifications.create', compact('projects', 'page_title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'spec_file' => 'required|file|mimes:pdf,doc,docx',
        ]);

        $path = $request->file('spec_file')->store('specs/'.date('Y/m'), 'public');

        $spec = Specification::create([
            'project_id' => $request->project_id,
            'uploaded_by' => Auth::id(),
            'original_filename' => $request->file('spec_file')->getClientOriginalName(),
            'stored_path' => $path,
        ]);

        return redirect()->route('specification.index')->with('success', 'Specification uploaded successfully');
    }

    public function show($id)
    {
        $specification = Specification::with(['project'])->findOrFail($id);
        $page_title = 'Specification Details';
        return view('admin.specifications.show', compact('specification', 'page_title'));
    }

    public function edit($id)
    {
        $specification = Specification::with(['project'])->findOrFail($id);
        $projects = Project::orderByDesc('id')->get();
        $page_title = 'Edit Specification';
        return view('admin.specifications.edit', compact('specification', 'projects', 'page_title'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'spec_file' => 'nullable|file|mimes:pdf,doc,docx',
        ]);

        $specification = Specification::findOrFail($id);

        if ($request->hasFile('spec_file')) {
            // Delete old file
            if ($specification->stored_path && Storage::disk('public')->exists($specification->stored_path)) {
                Storage::disk('public')->delete($specification->stored_path);
            }

            $path = $request->file('spec_file')->store('specs/'.date('Y/m'), 'public');
            $specification->stored_path = $path;
            $specification->original_filename = $request->file('spec_file')->getClientOriginalName();
        }

        $specification->project_id = $request->project_id;
        $specification->save();

        return redirect()->route('specification.index')->with('success', 'Specification updated successfully');
    }

    public function destroy($id)
    {
        $specification = Specification::findOrFail($id);
        
        // Delete file from storage
        if ($specification->stored_path && Storage::disk('public')->exists($specification->stored_path)) {
            Storage::disk('public')->delete($specification->stored_path);
        }
        
        $specification->delete();

        return redirect()->route('specification.index')->with('success', 'Specification deleted successfully');
    }

    public function download($id)
    {
        $specification = Specification::findOrFail($id);
        
        if (!Storage::disk('public')->exists($specification->stored_path)) {
            return redirect()->back()->with('error', 'File not found');
        }

        return Storage::disk('public')->download($specification->stored_path, $specification->original_filename);
    }
}
