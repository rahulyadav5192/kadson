<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\AdminActivities;
use App\Models\Catalogue;
use Auth;
use DB;
use Illuminate\Http\Request;

class CataloguesController extends Controller
{
    public function __construct()
    {
        date_default_timezone_set('Asia/Dubai');
    }

    public function index()
    {
        $data = Catalogue::orderBy('order_no', 'ASC')->get();
        return view('backend.catalogues.index', compact('data'));
    }

    public function create()
    {
        return view('backend.catalogues.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:4096',
            'document' => 'required|file|mimes:pdf,doc,docx|max:20480',
        ]);

        $thumbnailName = '';
        if ($request->hasFile('thumbnail')) {
            $image = $request->file('thumbnail');
            $thumbnailName = time() . '_thumb.' . $image->getClientOriginalExtension();
            $thumbPath = public_path('/uploads/catalogues/thumbnails');
            if (!is_dir($thumbPath)) {
                mkdir($thumbPath, 0755, true);
            }
            $image->move($thumbPath, $thumbnailName);
        }

        $documentName = '';
        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $documentName = time() . '_doc.' . $file->getClientOriginalExtension();
            $docPath = public_path('/uploads/catalogues/documents');
            if (!is_dir($docPath)) {
                mkdir($docPath, 0755, true);
            }
            $file->move($docPath, $documentName);
        }

        $maxOrder = Catalogue::max('order_no');

        Catalogue::create([
            'name' => $request->name,
            'thumbnail' => $thumbnailName,
            'document' => $documentName,
            'order_no' => $maxOrder ? ($maxOrder + 1) : 1,
            'status' => $request->active ? 1 : 0,
        ]);

        AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'added new catalogue ' . $request->name,
        ]);

        return redirect()->route('catalogues.index')
            ->with('success', 'Catalogue added successfully');
    }

    public function edit($id)
    {
        $data = Catalogue::findOrFail($id);
        return view('backend.catalogues.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:4096',
            'document' => 'nullable|file|mimes:pdf,doc,docx|max:20480',
        ]);

        $data = Catalogue::findOrFail($id);
        $data->name = $request->name;
        $data->status = $request->active ? 1 : 0;

        if ($request->hasFile('thumbnail')) {
            $image = $request->file('thumbnail');
            $thumbnailName = time() . '_thumb.' . $image->getClientOriginalExtension();
            $thumbPath = public_path('/uploads/catalogues/thumbnails');
            if (!is_dir($thumbPath)) {
                mkdir($thumbPath, 0755, true);
            }
            $image->move($thumbPath, $thumbnailName);
            $data->thumbnail = $thumbnailName;
        }

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $documentName = time() . '_doc.' . $file->getClientOriginalExtension();
            $docPath = public_path('/uploads/catalogues/documents');
            if (!is_dir($docPath)) {
                mkdir($docPath, 0755, true);
            }
            $file->move($docPath, $documentName);
            $data->document = $documentName;
        }

        $data->save();

        AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'updated catalogue ' . $request->name,
        ]);

        return redirect()->route('catalogues.index')
            ->with('success', 'Catalogue updated successfully');
    }

    public function destroy($id)
    {
        $data = Catalogue::findOrFail($id);
        DB::table('catalogues')->where('id', $id)->delete();

        AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'deleted catalogue ' . $data->name,
        ]);

        return redirect()->route('catalogues.index')
            ->with('success', 'Catalogue deleted successfully');
    }
}

