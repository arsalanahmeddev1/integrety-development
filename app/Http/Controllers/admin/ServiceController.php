<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:services-list|services-create|services-edit|services-delete', ['only' => ['index','store']]);
        $this->middleware('permission:services-create', ['only' => ['create','store']]);
        $this->middleware('permission:services-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:services-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()){
            $query = Service::orderby('id', 'ASC')->where('id', '>', 0);
            if($request['search'] != ""){
                $query->where('title', 'like', '%'. $request['search'] .'%');
            }
            if($request['status']!="All"){
                if($request['status']==2){
                    $request['status'] = 0;
                }
                $query->where('status', $request['status']);
            }
            $models = $query->paginate(10);
            return (string) view('admin.service.search', compact('models'));
        }
        $page_title = 'All Services';
        $models = Service::orderby('id', 'ASC')->paginate(10);
        return view('admin.service.index', compact("models","page_title"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $page_title = 'Add Service';
        return view('admin.service.create', compact('page_title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'required|string',
        ]);

        $model = new Service();
		
		if ($request->hasFile('icon') && $request->file('icon')->isValid()) {
            $photo = date('YmdHis').'.'.$request->file('icon')->getClientOriginalExtension();
            $request->icon->move(public_path('/admin/assets/images/services'), $photo);
            $model->icon = $photo;
        }

        $model->created_by = Auth::user()->id;
        $model->title = $request->title;
        $model->description = $request->description; 
        $model->save();

        return redirect()->route('services.index')->with('message', 'Service Added Successfully !');

    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        $page_title = 'Show Service';
        $model = Service::where('id', $service->id)->first();
        return view('admin.service.show', compact('model', 'page_title'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $page_title = 'Edit Service';
        $model = Service::where('id', $id)->first();
        return view('admin.service.edit', compact("model", "page_title"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $update = Service::where('id', $id)->first();
        
        if (!$update) {
            return redirect()->route('services.index')->with('error', 'Service not found!');
        }
        
        // Check if icon is required based on existing icon
        $iconRequired = empty($update->icon) ? 'required' : 'nullable';
        
        $validator = $request->validate([
            'title' => 'required|string|max:255',
            'icon' => $iconRequired . '|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'required|string',
        ]);
        
        if ($request->hasFile('icon') && $request->file('icon')->isValid()) {
            $photo = date('YmdHis').'.'.$request->file('icon')->getClientOriginalExtension();
            $request->icon->move(public_path('/admin/assets/images/services'), $photo);
            $update->icon = $photo;
        }

        $update->created_by = Auth::user()->id;
        $update->title = $request->title;
        $update->description = $request->description; 
        $update->save();

        return redirect()->route('services.index')->with('message', 'Service Updated Successfully !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $model = Service::where('id', $id)->first();
        if ($model) {
            $model->delete();
            return true;
        } else {
            return response()->json(['message' => 'Failed '], 404);
        }
    }
}
