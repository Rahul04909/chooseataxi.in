<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SendMessage;
use App\Models\GoogleNotificationToken;
use Excel;
use Illuminate\Http\Request;

class SendMessageController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn   = "Send Message";
        $this->pn   = "Send Messages";
        $this->rpn  = "send-messages";
        $this->itm  = "sendMessage";
        $this->itms = "sendMessages";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $sendMessages = SendMessage::query();

        if (! empty($request->search)) {
            $request->search = trim($request->search);
            $sendMessages->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('type', 'like', '%' . $request->search . '%')
                    ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        if (! empty($request->status)) {
            $sendMessages->where('status', $request->status);
        }

        $sendMessages->orderBy('id', 'desc');

        return $sendMessages;
    }
    public function index(Request $request)
    {

        $request->validate([
            'search' => 'nullable|string',
            'status' => 'nullable|in:Active,Inactive',
        ]);

        try {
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
            'name' => 'required|string|unique:send_messages,name,' . $request->id,
        ]);
        try {
            $sendMessage = SendMessage::updateOrCreate(
                ['id' => $request->id],
                [
                    'name'        => $request->name,
                    'description' => $request->description,
                    'type'        => $request->type ?? 'Firebase',
                    'status'      => $request->status,
                ]
            );

            $status = GoogleNotificationToken::bookingStatusNotification(null, 'Admin Message',null,$sendMessage->name ,strip_tags($sendMessage->description));
            if ($status) {
                return $this->error($status);
            }

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($sendMessage->getMedia('image')->count()) {
                    $sendMessage->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $sendMessage->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $sendMessage->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->toMediaCollection('image');
                }
            }

            return $this->successMessage($this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.');

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(SendMessage $sendMessage)
    {
        $data[$this->itm] = $sendMessage;
        $data['tnm']      = strtolower($this->sn);
        $data['rnm']      = $this->rpn;
        return view('admin.' . $this->rpn . '.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $sendMessages = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if ($sendMessages->count()) {
                $data[$this->itms] = $sendMessages;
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
            SendMessage::whereNotIn('id', $request->ids)->update(['position' => count($request->ids) + 1]);

            $sendMessages = SendMessage::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , " . implode(", ", $request->ids) . ") ASC")->get();

            if ($sendMessages->count()) {
                foreach ($sendMessages as $key => $sendMessage) {
                    $sendMessage->update([
                        'id'       => $sendMessage->id,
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
            $sendMessages = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if ($sendMessages->count()) {
                return Excel::download(new send() - messageExport($sendMessages), 'send-messages-' . time() . '.xlsx');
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
            Excel::import(new send() - messageImport(), request()->file('file'));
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
            $sendMessage = SendMessage::find($request->id);
            if ($sendMessage) {
                if ($sendMessage->getMedia($request->media)->count()) {
                    $sendMessage->clearMediaCollection($request->media);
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
            $sendMessages = SendMessage::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($sendMessages->get() as $sendMessage) {
                        if ($sendMessage->getMedia('image')->count()) {
                            $sendMessage->clearMediaCollection('image');
                        }
                    }
                    $sendMessages->forceDelete();
                    return $this->successMessage($this->pn . ' deleted successfully.');
                    break;
                case 'Active':
                    $sendMessages->update(['status' => 'Active']);
                    return $this->successMessage($this->pn . ' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $sendMessages->update(['status' => 'Inactive']);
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