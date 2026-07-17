<?php
namespace App\Http\Controllers\Api\Partner\V2;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\Partner\V2\NotificationResource;
use App\Models\SendMessage;
use Illuminate\Http\Request;
use Carbon\Carbon;

class NotificationController extends Controller
{
    public $msg;

    public function __construct()
    {
        $this->msg = "Notification";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'page'   => 'required|numeric',
            'limit'  => 'numeric',
        ]);

        try {
            $notifications = SendMessage::where('status', 'Active');
                // ->where('created_at', '>=', Carbon::now()->subMonth());

            if ($request->search) {
                $notifications->where('name', 'like', '%' . $request->search . '%');
            }

            $notifications = $notifications
                ->orderBy('id', 'desc')
                ->paginate($request->limit ?? config('app.records_limit'));

            $data['notifications'] = NotificationResource::collection($notifications);
            $data['hasData']  = $notifications->hasMorePages();
            $message          = $this->msg . "s listing.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
