<?php
namespace App\Http\Controllers\Admin;

use App\Exports\ApiCityExport;
use App\Http\Controllers\Controller;
use App\Imports\ApiCityImport;
use App\Models\ApiCity;
use Excel;
use Illuminate\Http\Request;

class ApiCityController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "API city";
        $this->pn = "API cities";
        $this->rpn = "api-cities";
        $this->itm = "apiCity";
        $this->itms = "apiCities";
    }

    /* -----------------------------
     | Query Builder
     |-----------------------------*/
    public function _getQuery(Request $request)
    {
        $apiCities = ApiCity::query();

        if (!empty($request->search)) {
            $search = trim($request->search);
            $apiCities->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('tag_line', 'like', "%{$search}%");
            });
        }

        if (!empty($request->status)) {
            $apiCities->where('status', $request->status);
        }

        return $apiCities->orderBy('id', 'desc');
    }

    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string',
            'status' => 'nullable|in:Active,Inactive',
        ]);

        try {
            $data['tnm'] = $this->pn;
            $data['btnm'] = $this->sn;
            $data['rnm'] = $this->rpn;

            $query = $this->_getQuery($request);

            $data[$this->itms] = $query->paginate($request->limit ?? config('app.records_limit'));
            $data['totalRecords'] = $query->count();

            if ($request->ajax() && $request->ax) {
                return view("admin.{$this->rpn}.pagination", $data)->render();
            }

            return view("admin.{$this->rpn}.index", $data);

        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function create()
    {
        return view("admin.{$this->rpn}.create", [
            'tnm' => strtolower($this->sn),
            'rnm' => $this->rpn,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:api_cities,name,' . $request->id,
        ]);

        try {
            $apiCity = ApiCity::updateOrCreate(
                ['id' => $request->id],
                [
                    'name' => $request->name,
                    'is_pickup' => $request->has('is_pickup') ? 1 : 0,
                    'is_drop' => $request->has('is_drop') ? 1 : 0,
                    'status' => $request->status,
                ]
            );

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                $apiCity->clearMediaCollection('image');

                $media = $apiCity->addMediaFromRequest('image')
                    ->usingFileName(time() . '.' . $request->image->extension());

                config('app.media_upload') === 's3'
                    ? $media->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3')
                    : $media->toMediaCollection('image');
            }

            return $this->successMessage(
                $this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.'
            );

        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(ApiCity $apiCity)
    {
        return view("admin.{$this->rpn}.edit", [
            $this->itm => $apiCity,
            'tnm' => strtolower($this->sn),
            'rnm' => $this->rpn,
        ]);
    }

    public function sorting(Request $request)
    {
        try {
            $apiCities = $this->_getQuery($request)->get();

            if ($apiCities->isEmpty()) {
                return redirect()->back();
            }

            return view("admin.{$this->rpn}.sorting", [
                $this->itms => $apiCities,
                'tnm' => $this->pn,
                'rnm' => $this->rpn,
            ]);

        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function storeSorting(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
        ]);

        try {
            ApiCity::whereNotIn('id', $request->ids)
                ->update(['position' => count($request->ids) + 1]);

            foreach ($request->ids as $index => $id) {
                ApiCity::where('id', $id)->update(['position' => $index + 1]);
            }

            return $this->successMessage($this->pn . ' sorting saved successfully.');

        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function export(Request $request)
    {
        $apiCities = $this->_getQuery($request)->get();

        return $apiCities->isEmpty()
            ? redirect()->back()
            : Excel::download(new ApiCityExport($apiCities), 'ApiCities-' . time() . '.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx',
        ]);

        try {
            Excel::import(new ApiCityImport(), $request->file('file'));
            return $this->successMessage($this->pn . ' file imported successfully.');

        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function media(Request $request)
    {
        $request->validate([
            'id' => 'required|numeric',
            'media' => 'required|string',
        ]);

        try {
            $apiCity = ApiCity::find($request->id);

            if (!$apiCity) {
                return $this->error('Sorry! Something went wrong.');
            }

            $apiCity->clearMediaCollection($request->media);
            return $this->successMessage('Image deleted successfully.');

        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function action(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
            'action' => 'required|in:Delete,Active,Inactive',
        ]);

        try {
            $apiCities = ApiCity::whereIn('id', $request->ids);

            match ($request->action) {
                'Delete' => $apiCities->each(fn($c) => $c->clearMediaCollection('image'))->forceDelete(),
                'Active' => $apiCities->update(['status' => 'Active']),
                'Inactive' => $apiCities->update(['status' => 'Inactive']),
            };

            return $this->successMessage($this->pn . ' action completed successfully.');

        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
