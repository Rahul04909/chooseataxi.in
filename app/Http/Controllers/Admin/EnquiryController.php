<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enquiry;
use App\Models\UniqueNumber;
use App\Exports\EnquiryExport;
use App\Imports\EnquiryImport;
use Excel;
use Netflie\WhatsAppCloudApi\WhatsAppCloudApi;
use Netflie\WhatsAppCloudApi\WebHook;
use Netflie\WhatsAppCloudApi\Message\Template\Component;
use Netflie\WhatsAppCloudApi\Message\Media\LinkID;
use Netflie\WhatsAppCloudApi\Message\Media\MediaObjectID;

class EnquiryController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;
    public $whatsapp_cloud_api;
    public $webhook;

    public function __construct()
    {
        $this->sn = "Booking";
        $this->pn = "Bookings";
        $this->rpn = "enquiries";
        $this->itm = "enquiry";
        $this->itms = "enquiries";
        $this->whatsapp_cloud_api = new WhatsAppCloudApi([
            'from_phone_number_id' => config('whatsapp.from_phone_number_id'),
            'access_token' => config('whatsapp.access_token'),
        ]);

        $this->webhook = new WebHook();

    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $enquiries = Enquiry::getQuery();

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $enquiries->where(function ($query) use ($request) {
                $query->where('users.name', 'like', '%' . $request->search . '%')
                ->orWhere('users.phone', 'like', '%' . $request->search . '%')
                ->orWhere('users.email', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $enquiries->where('enquiries.status', $request->status);
        }

        $enquiries->where('type', '!=', 'Search Cab')->orderBy('enquiries.id', 'desc');

        return $enquiries;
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
            // return $this->_getQuery($request)->toRawSql();
            $data[$this->itms] = $this->_getQuery($request)->paginate($request->limit ? $request->limit : config('app.records_limit'))->onEachSide(1);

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
        try {
            $inputs = [
                'subject' => $request->subject,
                'message' => $request->message,
                'custom_data' => $request->custom_data,
                'type' => $request->type,
                'status' => $request->status,
            ];
            if(!$request->id) {
                $inputs['request_no'] = getRequestId();
            }

            $enquiry = Enquiry::updateOrCreate(
                ['id' => $request->id],
                $inputs
            );


            // $mediaId = WhatsAppTemplate::where(['name' => 'welcome_template'])->first()->media_id;

            // $component_header = [
            //     [
            //         'type' => 'image',
            //         'image' => [
            //             'id' => $mediaId
            //         ],
            //     ],

            // ];

            // $components = new Component($component_header);

            // $this->whatsapp_cloud_api->sendTemplate($phone, 'welcome_template', 'en_US', $components);


            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($enquiry->getMedia('image')->count()) {
                    $enquiry->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $enquiry->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $enquiry->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->toMediaCollection('image');
                }
            }

            return $this->successMessage($this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(Enquiry $enquiry)
    {
        $data[$this->itm] = $enquiry;
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        return view('admin.' . $this->rpn . '.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $enquiries = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($enquiries->count()) {
                $data[$this->itms] = $enquiries;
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
            Enquiry::whereNotIn('id', $request->ids)->update(['position' => count($request->ids) + 1]);

            $enquiries = Enquiry::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , " . implode(", ", $request->ids) . ") ASC")->get();

            if ($enquiries->count()) {
                foreach ($enquiries as $key => $enquiry) {
                    $enquiry->update([
                        'id' => $enquiry->id,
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
            $enquiries = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($enquiries->count()) {
                return Excel::download(new BrandExport($enquiries), 'Brands-' . time() . '.xlsx');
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
            Excel::import(new BrandImport(), request()->file('file'));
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
            $enquiry = Enquiry::find($request->id);
            if ($enquiry) {
                if ($enquiry->getMedia($request->media)->count()) {
                    $enquiry->clearMediaCollection($request->media);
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
            $enquiries = Enquiry::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($enquiries->get() as $enquiry) {
                        if ($enquiry->getMedia('image')->count()) {
                            $enquiry->clearMediaCollection('image');
                        }
                    }
                    $enquiries->forceDelete();
                    return $this->successMessage($this->pn . ' deleted successfully.');
                    break;
                case 'Active':
                    $enquiries->update([ 'status' => 'Active']);
                    return $this->successMessage($this->pn . ' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $enquiries->update([ 'status' => 'Inactive']);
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

    public function createWhatsAppMediaId(Request $request)
    {

        // $mediaId = WhatsAppTemplate::where(['name' => 'product_catalogue'])->first()->media_id;

        // $link_id = new LinkID(config('app.url') . '/choose-ataxi-products-catalogue.pdf');

        // $component_header = [
        //     [
        //         'type' => 'link',
        //         'link' =>  $link_id,
        //     ],

        // ];

        // $components = new Component($component_header);

        // dd($this->whatsapp_cloud_api->sendTemplate('8359995767', 'welcome_to_starmax', 'en_US', $components));


        // $response = $this->whatsapp_cloud_api->uploadMedia('choose-ataxi-products-catalogue.pdf');
        // WhatsAppTemplate::where(['name' => 'product_catalogue'])->update(['media_id' => $response->decodedBody()['id']]);
        // dd($response->decodedBody()['id']);

    }

    public function whatsappWebhook(Request $request)
    {
        if ($request->isMethod('get')) {
            echo $this->webhook->verify($_GET, "MlWH3sa1i2cWygQICu4putCv85lwsX");
        }

        if ($request->isMethod('post')) {

            $payload = json_decode(file_get_contents('php://input'));

            // \Log::channel('whatsapp')->info(json_encode($payload));

            $message = $payload->entry[0]->changes[0]->value->messages[0];

            $this->whatsapp_cloud_api->markMessageAsRead($message->id);

            $phone = substr($message->from, 2, 10);

            $user = User::select('name')->where("phone", $phone)->first();

            $contactMessage = "*Customer Info:*";

            if($user) {
                $contactMessage .= "\nName: *" . $user->name . "*";
            }

            $contactMessage .= "\nPhone: *" . $phone . "*";

            if($message->type != "text") {
                $this->whatsapp_cloud_api->sendTextMessage(
                    config('whatsapp.phone_number'),
                    $contactMessage,
                    true
                );
            }

            switch ($message->type) {
                case 'image':
                    $this->whatsapp_cloud_api->sendImage(config('whatsapp.phone_number'), new MediaObjectID($message->image->id));
                    break;
                case 'text':

                    $contactMessage .= "\nMessage: *" . $message->text->body . "*";

                    $this->whatsapp_cloud_api->sendTextMessage(
                        config('whatsapp.phone_number'),
                        $contactMessage,
                        true
                    );
                    break;
                default:

                    break;
            }

        }
    }
}