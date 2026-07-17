<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Type;
use Excel;
use Illuminate\Http\Request;

class TypeController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn   = "Car Type";
        $this->pn   = "Car Types";
        $this->rpn  = "types";
        $this->itm  = "type";
        $this->itms = "types";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $types = Type::query();

        if (! empty($request->search)) {
            $request->search = trim($request->search);
            $types->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('tag_line', 'like', '%' . $request->search . '%');
            });
        }

        if (! empty($request->status)) {
            $types->where('status', $request->status);
        }

        $types->orderBy('id', 'desc');

        return $types;
    }
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string',
            'status' => 'nullable|in:Active,Inactive',
        ]);

        try {
            if ($request->test) {
                foreach (Type::all() as $type) {
                    $type->compatibility = Type::pluck("name")->toArray();
                    $type->save();
                }
            }
            $data['tnm']  = $this->pn;
            $data['btnm'] = $this->sn;
            $data['rnm']  = $this->rpn;

            $data[$this->itms] = $this->_getQuery($request)->paginate($request->limit ? $request->limit : config('app.records_limit'));

            $data['totalRecords'] = $this->_getQuery($request)->count();

            if (request()->ajax() && $request->ax) {
                return view('admin.' . $this->rpn . '.pagination', $data)->render();
            } else {
                return view('admin.' . $this->rpn . '.index', $data);
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function create()
    {
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        return view('admin.' . $this->rpn . '.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:brands,name,' . $request->id,
        ]);
        try {
            $type = Type::updateOrCreate(
                ['id' => $request->id],
                [
                    'name'        => $request->name,
                    'tag_line'    => $request->tag_line,
                    'description' => $request->description,
                    'position'    => $request->position ?? 0,
                    'status'      => $request->status,
                ]
            );

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($type->getMedia('image')->count()) {
                    $type->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $type->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $type->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->toMediaCollection('image');
                }
            }

            return $this->successMessage($this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.');

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(Type $type)
    {
        $data[$this->itm] = $type;
        $data['tnm']      = strtolower($this->sn);
        $data['rnm']      = $this->rpn;
        return view('admin.' . $this->rpn . '.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $types = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if ($types->count()) {
                $data[$this->itms] = $types;
                $data['tnm']       = $this->pn;
                $data['rnm']       = $this->rpn;
                return view('admin.' . $this->rpn . '.sorting', $data);
            } else {
                return redirect()->back();
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function storeSorting(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
        ]);

        try {
            Type::whereNotIn('id', $request->ids)->update(['position' => count($request->ids) + 1]);

            $types = Type::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , " . implode(", ", $request->ids) . ") ASC")->get();

            if ($types->count()) {
                foreach ($types as $key => $type) {
                    $type->update([
                        'id'       => $type->id,
                        'position' => $key + 1,
                    ]);
                }
            }

            return $this->successMessage($this->pn . ' sorting saved successfully.');

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function export(Request $request)
    {
        try {
            $types = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if ($types->count()) {
                return Excel::download(new BrandExport($types), 'Brands-' . time() . '.xlsx');
            } else {
                return redirect()->back();
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx',
        ]);
        try {
            Excel::import(new BrandImport(), request()->file('file'));
            return $this->successMessage($this->pn . ' file imported successfully.');
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function media(Request $request)
    {
        $request->validate([
            'id'    => 'required|numeric',
            'media' => 'required|string',
        ]);

        try {
            $type = Type::find($request->id);
            if ($type) {
                if ($type->getMedia($request->media)->count()) {
                    $type->clearMediaCollection($request->media);
                }
                return $this->successMessage('Sorry! Image deleted successfully.');
            } else {
                return $this->error('Sorry! Something went wrong.');
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function action(Request $request)
    {
        $request->validate([
            'ids'    => 'required|array|min:1',
            'action' => 'required|string|in:Delete,Active,Inactive',
        ]);

        try {
            $types = Type::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($types->get() as $type) {
                        if ($type->getMedia('image')->count()) {
                            $type->clearMediaCollection('image');
                        }
                    }
                    $types->forceDelete();
                    return $this->successMessage($this->pn . ' deleted successfully.');
                    break;
                case 'Active':
                    $types->update(['status' => 'Active']);
                    return $this->successMessage($this->pn . ' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $types->update(['status' => 'Inactive']);
                    return $this->successMessage($this->pn . ' Status changed to Inactive successfully.');
                    break;
                default:
                    return $this->error('Sorry! Something went wrong.');
                    break;
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
