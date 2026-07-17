<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FrequentlyAskedQuestion;
use App\Exports\FrequentlyAskedQuestionExport;
use App\Imports\FrequentlyAskedQuestionImport;
use Excel;

class FrequentlyAskedQuestionController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "Frequently Asked Question";
        $this->pn = "Frequently Asked Questions";
        $this->rpn = "faqs";
        $this->itm = "frequentlyAskedQuestion";
        $this->itms = "frequentlyAskedQuestions";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $frequentlyAskedQuestions = FrequentlyAskedQuestion::query();

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $frequentlyAskedQuestions->where(function ($query) use ($request) {
                $query->where('question', 'like', '%' . $request->search . '%')
                ->orWhere('answer', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $frequentlyAskedQuestions->where('status', $request->status);
        }

        $frequentlyAskedQuestions->orderBy('id', 'desc');

        return $frequentlyAskedQuestions;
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
                return view('admin.'.$this->rpn.'.pagination', $data)->render();
            } else {
                return view('admin.'.$this->rpn.'.index', $data);
            }
        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function create()
    {
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        return view('admin.'.$this->rpn.'.create', $data);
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
            'question' => 'required|string|unique:frequently_asked_questions,question,'.$request->id,
            'answer' => 'required|string',
        ]);
        try {
            $frequentlyAskedQuestion = FrequentlyAskedQuestion::updateOrCreate(
                ['id' => $request->id],
                [
                    'question' => $request->question,
                    'answer' => $request->answer,
                    'position' => $request->position??0,
                    'status' => $request->status,
                ]
            );

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($frequentlyAskedQuestion->getMedia('image')->count()) {
                    $frequentlyAskedQuestion->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $frequentlyAskedQuestion->addMediaFromRequest('image')->usingFileName(time().'.'.$request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $frequentlyAskedQuestion->addMediaFromRequest('image')->usingFileName(time().'.'.$request->image->extension())->toMediaCollection('image');
                }
            }

            return $this->successMessage($this->sn.' '.($request->id ? 'updated' : 'created').' successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit($id)
    {
        $data[$this->itm] = FrequentlyAskedQuestion::find($id);
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        return view('admin.'.$this->rpn.'.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $frequentlyAskedQuestions = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($frequentlyAskedQuestions->count()) {
                $data[$this->itms] = $frequentlyAskedQuestions;
                $data['tnm'] = $this->pn;
                $data['rnm'] = $this->rpn;
                return view('admin.'.$this->rpn.'.sorting', $data);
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
            FrequentlyAskedQuestion::whereNotIn('id', $request->ids)->update(['position' => count($request->ids)+1]);

            $frequentlyAskedQuestions = FrequentlyAskedQuestion::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , ".implode(", ", $request->ids).") ASC")->get();

            if ($frequentlyAskedQuestions->count()) {
                foreach ($frequentlyAskedQuestions as $key => $frequentlyAskedQuestion) {
                    $frequentlyAskedQuestion->update([
                        'id' => $frequentlyAskedQuestion->id,
                        'position' => $key+1,
                    ]);
                }
            }

            return $this->successMessage($this->pn.' sorting saved successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function export(Request $request)
    {
        try {
            $frequentlyAskedQuestions = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($frequentlyAskedQuestions->count()) {
                return Excel::download(new FrequentlyAskedQuestionExport($frequentlyAskedQuestions), 'FrequentlyAskedQuestions-' . time() . '.xlsx');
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
            Excel::import(new FrequentlyAskedQuestionImport(), request()->file('file'));
            return $this->successMessage($this->pn.' file imported successfully.');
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
            $frequentlyAskedQuestion = FrequentlyAskedQuestion::find($request->id);
            if ($frequentlyAskedQuestion) {
                if ($frequentlyAskedQuestion->getMedia($request->media)->count()) {
                    $frequentlyAskedQuestion->clearMediaCollection($request->media);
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
            $frequentlyAskedQuestions = FrequentlyAskedQuestion::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($frequentlyAskedQuestions->get() as $frequentlyAskedQuestion) {
                        if ($frequentlyAskedQuestion->getMedia('image')->count()) {
                            $frequentlyAskedQuestion->clearMediaCollection('image');
                        }
                    }
                    $frequentlyAskedQuestions->forceDelete();
                    return $this->successMessage($this->pn.' deleted successfully.');
                    break;
                case 'Active':
                    $frequentlyAskedQuestions->update([ 'status' => 'Active']);
                    return $this->successMessage($this->pn.' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $frequentlyAskedQuestions->update([ 'status' => 'Inactive']);
                    return $this->successMessage($this->pn.' Status changed to Inactive successfully.');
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
