<?php
namespace App\Models;

use Carbon\Carbon;
use DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Order extends Model implements HasMedia
{
    use SoftDeletes;
    use InteractsWithMedia;

    protected $fillable = [
        "order_no",
        "invoice_no",
        "payment_order_id",
        "name",
        "email",
        "phone_code",
        "phone",
        "type",
        "pickup",
        "plat",
        "plng",
        "drop",
        "start_date",
        "start_time",
        "end_date",
        "end_time",
        "source_url",
        "package",
        "city",
        "product_name",
        "terms_and_conditions",
        "total_seats",
        "toll",
        "tax",
        "night_charges",
        "driver_allowance",
        "parking",
        "extra_per_km",
        "distance",
        "subtotal",
        "gst_charge",
        "gst_amount",
        "company_name",
        "company_gst_number",
        "discount_code",
        "coupon_discount",
        "total",
        "paid_amount",
        "due_amount",
        "cancellation",
        "image",
        "note",
        "user_id",
        "product_id",
        "city_id",
        "package_id",
        "status",
        "payment_mode",
        "payment_confirmed",
        "driver_id",
        "partner_id",
        "booking_url",
        "mail_sent",
        "creator_id",
        "show_in_app",
        "partner_product_id",
        "carrier",
        "commission",
        "total_days",
        "accepted_at",
        "cancelled_at",
        "completed_at",
        "refunded_at",
        "modified_at",
        "posted_from",
        'firebase_notification',
        'email_notification',
        'sms_notification',
        'whatsapp_notification',
        'customer_billing',
        'rewards',
        'is_profile_hide',
        'is_best_quote',
        'trip_started_at',
        'trip_ended_at',
    ];

    protected $casts = [
        'drop' => 'object',
        'start_date' => 'datetime',
        'start_time' => 'datetime',
        'end_date' => 'datetime',
        'end_time' => 'datetime',
        'trip_started_at' => 'datetime',
        'trip_ended_at' => 'datetime',
        'customer_billing' => 'object',
    ];

    protected $appends = ['discount', 'trip', 'can_complete', 'can_cancel'];

    public function getImage($name = "image", $size = null)
    {
        return $size ? $this->getFirstMediaUrl($name, $size) : $this->getFirstMediaUrl($name);
    }

    public function getImageAlt($name = "image", $type)
    {
        if ($this->getMedia($name)->count()) {
            return $type == 1 ? $this->getMedia($name)[0]['id'] : $this->getMedia($name)[0]['name'];
        } else {
            return;
        }
    }

    public function getCanCompleteAttribute()
    {
        return round(Carbon::parse(Carbon::parse($this->end_date->format('Y-m-d') . ' ' . $this->end_time->format('H:i:s')))->diffInMinutes(date('Y-m-d H:i:s'), false));
    }

    public function getCanCancelAttribute()
    {
        return round(Carbon::parse(date('Y-m-d H:i:s'))->diffInMinutes(Carbon::parse(Carbon::parse($this->start_date->format('Y-m-d') . ' ' . $this->start_time->format('H:i:s'))), false));
    }

    public function getTripAttribute()
    {
        switch ($this->type) {
            case 'One Way Trip':
                return "1";
                break;
            case 'Round Trip':
                return "2";
                break;
            case 'Local / Rental Trip':
                return "3";
                break;
            case 'Airport Transfer':
                return "4";
                break;

            default:
                return "1";
                break;
        }
    }

    public function getDiscountAttribute()
    {
        return $this->subtotal - $this->total;
    }

    public function review()
    {
        return $this->hasOne(OrderReview::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function partner()
    {
        return $this->belongsTo(User::class, 'partner_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function partnerProduct()
    {
        return $this->belongsTo(Product::class, 'partner_product_id');
    }

    public function transactions()
    {
        return $this->hasMany(UserTransaction::class, 'order_id')->orderBy('id', 'desc');
    }

    public function histories()
    {
        return $this->hasMany(OrderHistory::class, 'order_id')->orderBy('id', 'desc');
    }

    public function payment()
    {
        return $this->hasOne(OrderPayment::class)->where('type', 'Captured')->orderBy('id', 'desc');
    }

    public static function getQuery1($request, $conditions = [])
    {
        $orders = self::select(['orders.*', 'users.name as user_name', 'users.phone_code as user_phone_code', 'users.phone as user_phone', 'users.email as user_email', 'creators.name as creator_name', 'creators.phone_code as creator_phone_code', 'creators.phone as creator_phone', 'creators.email as creator_email', 'partners.name as partner_name', 'partners.phone_code as partner_phone_code', 'partners.phone as partner_phone', 'partners.email as partner_email', 'drivers.name as driver_name', 'drivers.phone_code as driver_phone_code', 'drivers.phone as driver_phone', 'drivers.email as driver_email', 'order_payments.status as payment_status', 'products.name as car_name', 'partner_products.name as partner_car_name', 'partner_products.vehicle_no as partner_car_vehicle_no']);

        $orders->join('users', function ($join) {
            $join->on('orders.user_id', '=', 'users.id');
        });

        $orders->join('users as creators', function ($join) {
            $join->on('orders.creator_id', '=', 'creators.id');
        });

        $orders->join('products', function ($join) {
            $join->on('orders.product_id', '=', 'products.id');
        });

        $orders->join('products as partner_products', function ($join) {
            $join->on('orders.partner_product_id', '=', 'partner_products.id');
        });

        $orders->leftJoin('users as partners', function ($join) {
            $join->on('orders.partner_id', '=', 'partners.id');
        });

        $orders->leftJoin('users as drivers', function ($join) {
            $join->on('orders.driver_id', '=', 'drivers.id');
        });

        $orders->leftJoin('order_payments', function ($join) {
            $join->on('orders.payment_order_id', '=', 'order_payments.payment_order_id');
        });

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $orders->where(function ($query) use ($request) {
                $query->where('orders.order_no', 'like', '%' . $request->search . '%')
                    ->orWhere('orders.invoice_no', 'like', '%' . $request->search . '%')
                    ->orWhere('orders.type', 'like', '%' . $request->search . '%')
                    ->orWhere('orders.name', 'like', '%' . $request->search . '%')
                    ->orWhere('orders.email', 'like', '%' . $request->search . '%')
                    ->orWhere('orders.phone', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->type)) {
            $orders->where('orders.type', $request->type);
        }
        if (!empty($request->status)) {
            $orders->where('orders.status', $request->status);
        }

        switch (@$conditions['order_by']) {
            case 1:
                $orders->orderBy('id', 'desc');
                break;

            default:

                break;
        }

        return $orders;
    }

    public static function penalty($order)
    {

        $date1 = Carbon::now();
        $date2 = Carbon::parse($order->accepted_at);
        $startDiff = $date2->diffInMinutes($date1, false);

        if ($startDiff <= 5) {
            $penalty = 0;
        }

        if ($startDiff > 5 && $startDiff <= 15) {
            $penalty = 100;
        }

        if ($startDiff > 15 && $startDiff <= 30) {
            $penalty = 500;
        }

        if ($startDiff > 30 && $startDiff <= 60) {
            $penalty = 1000;
        }

        if ($startDiff > 60) {
            $penalty = 1500;
        }

        $date1 = Carbon::parse($order->start_date->format('Y-m-d') . ' ' . $order->start_time->format('H:i:s'));

        if ($startDiff <= 15 && $date2->diffInMinutes($date1, false) <= 180) {
            $penalty = 500;
        }

        if ($startDiff > 15 && $startDiff <= 30 && $date2->diffInMinutes($date1, false) <= 180) {
            $penalty = 1000;
        }

        if ($startDiff > 30 && $date2->diffInMinutes($date1, false) <= 180) {
            $penalty = 1500;
        }

        return $penalty;
    }

    public static function getQuery($request, $conditions = [])
    {
        $orders = self::select(['orders.*']);

        $orders->join('users', function ($join) {
            $join->on('orders.user_id', '=', 'users.id');
        });

        $orders->join('users as creators', function ($join) {
            $join->on('orders.creator_id', '=', 'creators.id');
        });

        $orders->join('products', function ($join) {
            $join->on('orders.product_id', '=', 'products.id');
        });

        $orders->leftJoin('products as partner_products', function ($join) {
            $join->on('orders.partner_product_id', '=', 'partner_products.id');
        });

        $orders->leftJoin('users as partners', function ($join) {
            $join->on('orders.partner_id', '=', 'partners.id');
        });

        $orders->leftJoin('users as drivers', function ($join) {
            $join->on('orders.driver_id', '=', 'drivers.id');
        });

        $orders->leftJoin('order_payments', function ($join) {
            $join->on('orders.payment_order_id', '=', 'order_payments.payment_order_id');
        });

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $orders->where(function ($query) use ($request) {
                $query->where('orders.order_no', 'like', '%' . $request->search . '%')
                    ->orWhere('orders.invoice_no', 'like', '%' . $request->search . '%')
                    ->orWhere('orders.type', 'like', '%' . $request->search . '%')
                    ->orWhere('orders.name', 'like', '%' . $request->search . '%')
                    ->orWhere('orders.email', 'like', '%' . $request->search . '%')
                    ->orWhere('orders.phone', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->type)) {
            $orders->where('orders.type', $request->type);
        }

        if (!empty($request->partner_id)) {
            $orders->where('orders.partner_id', $request->partner_id);
        }

        if (!empty($request->driver_id)) {
            $orders->where('orders.driver_id', $request->driver_id);
        }

        if (!empty($request->start_date)) {
            $orders->where('start_date', '>=', $request->start_date);
        }
        if (!empty($request->end_date)) {
            $orders->where('end_date', '<=', $request->end_date);
        }
        if (@$conditions['partner_app']) {
            $orders->where('orders.show_in_app', 'Yes');
        } else {
            if (!empty($request->status)) {
                $orders->where('orders.status', $request->status);
            }
        }

        // if (@$conditions['partner_app']) {
        //     $orders->where('orders.show_in_app', 'Yes');
        // } elseif (empty($request->status)) {
        //     $orders->whereIn('orders.status', ['Booking Confirmed', 'Booking Cancelled', 'Booking Refunded', 'Booking Completed', 'Booking Accepted']);
        // }

        $userId = auth()->id();
        if (@$conditions['partner_app']) {
            switch ($request->list_type) {
                case 1:
                    $orders->where(DB::raw("CONCAT(`start_date`,' ', `start_time`)"), '>=', Carbon::now()->format('Y-m-d H:i:s'))->whereIn('orders.status', ['Booking Confirmed', 'Booking Accepted']);
                    break;
                case 2:
                    $orders->where('orders.partner_id', $userId)->where('orders.status', 'Booking Accepted');
                    break;
                case 3:
                    $orders->where('orders.partner_id', $userId)->where('orders.status', 'Booking Accepted')->where(DB::raw("CONCAT(`start_date`,' ', `start_time`)"), '<=', Carbon::now()->format('Y-m-d H:i:s'))->where(DB::raw("CONCAT(`end_date`,' ', `end_time`)"), '>=', Carbon::now()->format('Y-m-d H:i:s'));
                    break;
                case 4:
                    $orders->where('orders.partner_id', $userId)->where('orders.status', 'Booking Completed');
                    break;
                case 5:
                    $orders->where('orders.creator_id', $userId)->whereIn('orders.status', ['Booking Confirmed', 'Booking Cancelled', 'Booking Accepted']);
                    break;
                case 6:
                    $orders->where('orders.driver_id', $userId)->whereIn('orders.status', ['Booking Accepted', 'Booking Completed']);
                    break;

                default:
                    $orders->where('orders.partner_id', $userId);
                    break;
            }
        }

        switch (@$conditions['order_by']) {
            case 1:
                $orders->orderBy('orders.id', 'desc');
                break;
            case 2:
                $orders->orderByRaw("status ASC, CONCAT(`start_date`,' ', `start_time`) ASC");
                break;

            default:

                break;
        }

        return $orders;
    }

    public static function getNewQuery($request, $conditions = [])
    {
        $orders = self::select(['orders.*']);

        $orders->join('users', function ($join) {
            $join->on('orders.user_id', '=', 'users.id');
        });

        $orders->join('users as creators', function ($join) {
            $join->on('orders.creator_id', '=', 'creators.id');
        });

        $orders->join('products', function ($join) {
            $join->on('orders.product_id', '=', 'products.id');
        });

        $orders->leftJoin('products as partner_products', function ($join) {
            $join->on('orders.partner_product_id', '=', 'partner_products.id');
        });

        $orders->leftJoin('users as partners', function ($join) {
            $join->on('orders.partner_id', '=', 'partners.id');
        });

        $orders->leftJoin('users as drivers', function ($join) {
            $join->on('orders.driver_id', '=', 'drivers.id');
        });

        $orders->leftJoin('order_payments', function ($join) {
            $join->on('orders.payment_order_id', '=', 'order_payments.payment_order_id');
        });

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $orders->where(function ($query) use ($request) {
                $query->where('orders.order_no', 'like', '%' . $request->search . '%')
                    ->orWhere('orders.invoice_no', 'like', '%' . $request->search . '%')
                    ->orWhere('orders.type', 'like', '%' . $request->search . '%')
                    ->orWhere('orders.name', 'like', '%' . $request->search . '%')
                    ->orWhere('orders.email', 'like', '%' . $request->search . '%')
                    ->orWhere('orders.phone', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->type)) {
            $orders->where('orders.type', $request->type);
        }

        if (!empty($request->partner_id)) {
            $orders->where('orders.partner_id', $request->partner_id);
        }

        if (!empty($request->driver_id)) {
            $orders->where('orders.driver_id', $request->driver_id);
        }

        if (!empty($request->start_date)) {
            $orders->where('start_date', '>=', $request->start_date);
        }
        if (!empty($request->end_date)) {
            $orders->where('end_date', '<=', $request->end_date);
        }
        if (@$conditions['partner_app']) {
            $orders->where('orders.show_in_app', 'Yes');
        } else {
            if (!empty($request->status)) {
                $orders->where('orders.status', $request->status);
            }
        }

        // if (@$conditions['partner_app']) {
        //     $orders->where('orders.show_in_app', 'Yes');
        // } elseif (empty($request->status)) {
        //     $orders->whereIn('orders.status', ['Booking Confirmed', 'Booking Cancelled', 'Booking Refunded', 'Booking Completed', 'Booking Accepted']);
        // }

        $userId = auth()->id();
        if (@$conditions['partner_app']) {
            switch ($request->list_type) {
                case 1:
                    $orders->where(DB::raw("CONCAT(`start_date`,' ', `start_time`)"), '>=', Carbon::now()->format('Y-m-d H:i:s'))->whereIn('orders.status', ['Booking Confirmed', 'Booking Accepted', 'Booking Pending']);
                    break;
                case 2:
                    $orders->where('orders.partner_id', $userId)->whereIn('orders.status', ['Booking Accepted', 'Booking Completed']);
                    break;
                case 3:
                    $orders->where('orders.partner_id', $userId)->where('orders.status', 'Booking Accepted')->where(DB::raw("CONCAT(`start_date`,' ', `start_time`)"), '<=', Carbon::now()->format('Y-m-d H:i:s'))->where(DB::raw("CONCAT(`end_date`,' ', `end_time`)"), '>=', Carbon::now()->format('Y-m-d H:i:s'));
                    break;
                case 4:
                    $orders->where('orders.partner_id', $userId)->where('orders.status', 'Booking Completed');
                    break;
                case 5:
                    $orders->where('orders.creator_id', $userId)->whereIn('orders.status', ['Booking Pending', 'Booking Confirmed', 'Booking Cancelled', 'Booking Accepted']);
                    break;
                case 6:
                    $orders->where('orders.driver_id', $userId)->whereIn('orders.status', ['Booking Accepted', 'Booking Completed']);
                    break;
                // Customer Booking History
                case 7:
                    $orders->where('orders.creator_id', $userId)->whereIn('orders.status', ['Booking Accepted', 'Booking Confirmed', 'Booking Pending', 'Booking Cancelled']);
                    break;
                case 8:
                    $orders->where('orders.creator_id', $userId)->where('orders.status', 'Booking Completed');
                    break;

                default:
                    $orders->where('orders.partner_id', $userId);
                    break;
            }
        }

        switch (@$conditions['order_by']) {
            case 1:
                $orders->orderBy('orders.id', 'desc');
                break;
            case 2:
                $orders->orderByRaw("status ASC, CONCAT(`start_date`,' ', `start_time`) ASC");
                break;
            case 3:
                $orders->where(function ($query) {
                    $query->where('orders.status', '!=', 'Booking Pending')
                        ->orWhere(function ($q) {
                            $q->where('orders.status', 'Booking Pending')
                                ->where('orders.created_at', '>=', Carbon::now()->subHours(6));
                        });
                })->orderByRaw("
                CASE
                    WHEN orders.status = 'Booking Accepted' THEN 1
                    WHEN orders.status = 'Booking Confirmed' THEN 2
                    WHEN orders.status = 'Booking Pending' THEN 3
                    WHEN orders.status = 'Booking Completed' THEN 4
                    WHEN orders.status = 'Booking Cancelled' THEN 5
                    ELSE 6
                END ASC,
                CONCAT(orders.start_date, ' ', orders.start_time) DESC
                ");
                break;

            default:

                break;
        }

        return $orders;
    }
}
