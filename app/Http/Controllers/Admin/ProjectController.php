<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\User;
use App\Exports\ProjectExport;
use App\Imports\ProjectImport;
use Excel;

class ProjectController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "Project";
        $this->pn = "Projects";
        $this->rpn = "projects";
        $this->itm = "project";
        $this->itms = "projects";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $projects = Project::getQuery();

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $projects->where(function ($query) use ($request) {
                $query->where('projects.name', 'like', '%' . $request->search . '%')
                ->orWhere('users.name', 'like', '%' . $request->search . '%')
                ->orWhere('users.email', 'like', '%' . $request->search . '%')
                ->orWhere('users.phone', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $projects->where('projects.status', $request->status);
        }

        $projects->orderBy('projects.id', 'desc');

        return $projects;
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

            $data[$this->itms] = $this->_getQuery($request)->paginate($request->limit ? $request->limit : config('app.records_limit'));

            $data['totalRecords'] = $this->_getQuery($request)->count();

            if (request()->ajax() && $request->ax) {
                return view('admin.' . $this->rpn . '.pagination', $data)->render();
            } else {
                return view('admin.' . $this->rpn . '.index', $data);
            }
        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function create()
    {
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        $data['clients'] = User::select('id', 'name')->whereHasRole(['client'])->orderBy('name', 'asc')->get();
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
            'name' => 'required|string|unique:projects,name,' . $request->id,
        ]);
        try {
            $project = Project::updateOrCreate(
                ['id' => $request->id],
                [
                    'user_id' => $request->user_id,
                    'name' => $request->name,
                    'description' => $request->description,
                    'total_cost' => $request->total_cost,
                    'start_date' => $request->start_date,
                    'delivery_date' => $request->delivery_date,
                    'domain' => $request->domain,
                    'domain_login' => $request->domain_login,
                    'domain_username' => $request->domain_username,
                    'domain_password' => $request->domain_password,
                    'hosting' => $request->hosting,
                    'hosting_login' => $request->hosting_login,
                    'hosting_username' => $request->hosting_username,
                    'hosting_password' => $request->hosting_password,
                    'position' => $request->position ?? 0,
                    'status' => $request->status
                ]
            );

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($project->getMedia('image')->count()) {
                    $project->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $project->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $project->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->toMediaCollection('image');
                }
            }

            return $this->successMessage($this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(Project $project)
    {
        $data[$this->itm] = $project;
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        $data['clients'] = User::select('id', 'name')->whereHasRole(['client'])->orderBy('name', 'asc')->get();

        return view('admin.' . $this->rpn . '.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $projects = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($projects->count()) {
                $data[$this->itms] = $projects;
                $data['tnm'] = $this->pn;
                $data['rnm'] = $this->rpn;
                return view('admin.' . $this->rpn . '.sorting', $data);
            } else {
                return redirect()->back();
            }
        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function storeSorting(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
        ]);

        try {
            Project::whereNotIn('id', $request->ids)->update(['position' => count($request->ids) + 1]);

            $projects = Project::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , " . implode(", ", $request->ids) . ") ASC")->get();

            if ($projects->count()) {
                foreach ($projects as $key => $project) {
                    $project->update([
                        'id' => $project->id,
                        'position' => $key + 1,
                    ]);
                }
            }

            return $this->successMessage($this->pn . ' sorting saved successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function export(Request $request)
    {
        try {
            $projects = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($projects->count()) {
                return Excel::download(new ProjectExport($projects), 'Projects-' . time() . '.xlsx');
            } else {
                return redirect()->back();
            }
        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx',
        ]);
        try {
            Excel::import(new ProjectImport(), request()->file('file'));
            return $this->successMessage($this->pn . ' file imported successfully.');
        } catch(Exception $e) {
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
            $project = Project::find($request->id);
            if ($project) {
                if ($project->getMedia($request->media)->count()) {
                    $project->clearMediaCollection($request->media);
                }
                return $this->successMessage('Sorry! Image deleted successfully.');
            } else {
                return $this->error('Sorry! Something went wrong.');
            }
        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function action(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
            'action' => 'required|string|in:Delete,Active,Inactive',
        ]);

        try {
            $projects = Project::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($projects->get() as $project) {
                        if ($project->getMedia('image')->count()) {
                            $project->clearMediaCollection('image');
                        }
                    }
                    $projects->forceDelete();
                    return $this->successMessage($this->pn . ' deleted successfully.');
                    break;
                case 'Active':
                    $projects->update([ 'status' => 'Active']);
                    return $this->successMessage($this->pn . ' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $projects->update([ 'status' => 'Inactive']);
                    return $this->successMessage($this->pn . ' Status changed to Inactive successfully.');
                    break;
                default:
                    return $this->error('Sorry! Something went wrong.');
                    break;
            }
        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}