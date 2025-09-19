<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\KeyFeature;
use Illuminate\Http\Request;
use Auth;

class KeyFeatureController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    function __construct()
    {
        $this->middleware('permission:key_feature-list|key_feature-create|key_feature-edit|key_feature-delete', ['only' => ['index','store']]);
        $this->middleware('permission:key_feature-create', ['only' => ['create','store']]);
        $this->middleware('permission:key_feature-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:key_feature-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = KeyFeature::orderby('id', 'desc')->where('id', '>', 0);
            if ($request['search'] != "") {
                $query->where('title', 'like', '%' . $request['search'] . '%');
            }
            if ($request['status'] != "All") {
                if ($request['status'] == 2) {
                    $request['status'] = 0;
                }
                $query->where('status', $request['status']);
            }
            $key_features = $query->paginate(10);
            return (string) view('admin.key-features.search', compact('key_features'));
        }
        $page_title = 'Key Features';
        $key_features = KeyFeature::orderby('id', 'desc')->paginate(10);
        return view('admin.key-features.index', compact("key_features", "page_title"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $page_title = 'Add Key Feature';
        return view('admin.key-features.create', compact('page_title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = $request->validate([
            'title' => 'required',
            'description' => 'required',
            /* 'image' => 'mimes:jpeg,jpg,png,gif|required|max:10000' // max 10000kb */
        ]);

        $key_feature = new KeyFeature();

        /* if (isset($request->image)) {
            $photo = date('d-m-Y-His').'.'.$request->file('image')->getClientOriginalExtension();
            $request->image->move(public_path('/admin/assets/images/key-features'), $photo);
            $key_feature->image = $photo;
        } */
        $key_feature->created_by = Auth::user()->id;
        $key_feature->title = $request->title; 
        $key_feature->description = $request->description; 
        $key_feature->save();

        return redirect()->route('key_feature.index')->with('message', 'Key Feature Added Successfully !');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $page_title = 'View Key Feature';
        $key_feature = KeyFeature::where('id', $id)->first();
        return view('admin.key-features.show', compact("key_feature", "page_title"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $page_title = 'Edit Key Feature';
        $key_feature = KeyFeature::where('id', $id)->first();
        return view('admin.key-features.edit', compact("key_feature", "page_title"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $update = KeyFeature::where('id', $id)->first();
        $validator = $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

       /*  if (isset($request->image)) {
            $photo = date('d-m-Y-His').'.'.$request->file('image')->getClientOriginalExtension();
            $Image = $request->image->move(public_path('/admin/assets/images/key-features'), $photo);
            $update->image = $photo;
        } */

        $update->title = $request->title; 
        $update->description = $request->description;
        $update->status = $request->status;
        $update->update();

        return redirect()->route('key_feature.index')->with('message', 'Key Feature Updated Successfully !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $key_feature = KeyFeature::where('id', $id)->first();
        if ($key_feature) {
            $key_feature->delete();
            return true;
        } else {
            return response()->json(['message' => 'Failed '], 404);
        }
    }
}
