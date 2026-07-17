<?php
namespace App\Models;

use App\Jobs\SendPushNotificationJob;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Google\Auth\HttpHandler\HttpHandlerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Kreait\Firebase\Messaging\AndroidConfig;
use Kreait\Firebase\Messaging\ApnsConfig;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class GoogleNotificationToken extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id', 'token',
    ];

    public static function order($order, $type = "")
    {
        // 'Booking Pending','Booking Confirmed','Booking Cancelled','Booking Refunded','Booking Accepted','Booking Completed'
        $tokens = GoogleNotificationToken::query();
        switch ($order->status) {
            case 'Booking Accepted':
                $title = 'Booking Accepted - ' . $order->type;
                $tokens->where('user_id', $order->creator_id);
                break;
            case 'Booking Completed':
                $title = 'Booking Completed - ' . $order->type;
                $tokens->where('user_id', $order->creator_id);
                break;
            case 'Booking Cancelled':
                $title = 'Booking Cancelled - ' . $order->type;
                $tokens->where('user_id', $order->creator_id);
                break;
            default:
                $title = 'New Booking - ' . $order->type;
                break;
        }
        $tokens = $tokens->get()->pluck('token');

        if ($tokens->count()) {

            $body = shortAddress($order->pickup);
            $drop = [];

            if (in_array($order->type, ['One Way Trip', 'Round Trip', 'Airport Transfer'])) {
                foreach ($order->drop as $item) {
                    $drop[] = shortAddress($item->drop);
                }

                $title .= ' @ ' . getPrice($order->total);

                $body .= ' = To => ' . end($drop);

            } elseif (in_array($order->type, ['Local / Rental Trip'])) {

                $title .= ' = City => ' . $order->city . ' @ ' . getPrice($order->total);

                $body .= ' = Package => ' . $order->package;
            }

            $tokens  = collect($tokens)->chunk(500);

            $message = CloudMessage::new ()->withNotification(Notification::create($title, $body))->withData(['order_id' => (string) $order->id])->withDefaultSounds();

            $config = AndroidConfig::fromArray([
                'ttl'          => '3600s',
                'priority'     => 'normal',
                'notification' => [
                    'icon'  => config('company.app.favicon'),
                    'color' => '#ffffff',
                    // 'sound' => 'booking.aac',
                ],
            ]);

            $message = $message->withAndroidConfig($config);

            $messaging = app('firebase.messaging');

            foreach ($tokens as $tokenIds) {
                $messaging->sendMulticast($message, array_values($tokenIds->toArray()));
            }
        } else {
            return "Token not found";
        }
    }

    public static function customMessage($request)
    {

        $tokens = GoogleNotificationToken::get()->pluck('token');

        if ($tokens->count()) {
            $tokens = collect($tokens)->chunk(500);

            $message = CloudMessage::new ()->withNotification(Notification::create($request->name, strip_tags($request->description), config('company.app.partner_app')));

            $messaging = app('firebase.messaging');

            foreach ($tokens as $tokenIds) {
                $messaging->sendMulticast($message, array_values($tokenIds->toArray()));
            }
        } else {
            return "Token not found";
        }

        // $tokens = GoogleNotificationToken::whereIn('user_id', [195, 197])->get()->pluck('token');
        // if($tokens->count()) {
        //     foreach ($tokens as $token) {
        //         $message = [
        //             "token" => $token,
        //             "notification" => [
        //                 "title" => $request->name,
        //                 "body" => strip_tags($request->description),
        //                 // "icon_image" => config('company.app.favicon'),
        //                 // "icon" => config('company.app.partner_app'),
        //                 "image" => config('company.app.partner_app'),
        //             ],
        //             "data" => [
        //                 "order_id" => "850",
        //             ],
        //             "webpush" => [
        //                 "fcm_options" => [
        //                     "link" => config('app.url')
        //                 ]
        //             ]
        //         ];
        //         self::sendMessage($message);
        //     }
        // }
    }

    public static function bookingConfirmed1($order)
    {
        try {
            $tokens = GoogleNotificationToken::whereIn('user_id', [195])
                ->whereNotNull('token')
                ->where('token', '!=', '')
                ->get()
                ->pluck('token')
                ->filter();

            if ($tokens->count()) {
                $tokens = collect($tokens)->chunk(500);
                $pickup = shortAddressV2($order->pickup);
                $drop   = [];
                $city   = $package   = null;

                if (in_array($order->type, ['One Way Trip', 'Round Trip', 'Airport Transfer'])) {
                    foreach ($order->drop as $item) {
                        $drop[] = shortAddressV2($item->drop);
                    }
                } else {
                    $city    = $order->city;
                    $package = $order->package;
                }

                $dropLocation = ! empty($drop) ? end($drop) : ($city ?? 'N/A');
                $summaryLine  = $pickup . " → " . $dropLocation;
                $subtitle     = "Type: {$order->type} • ₹" . number_format($order->total);

                $message = CloudMessage::new ()
                    ->withNotification(
                        Notification::create("🚖 New Booking Available!", "$summaryLine · $subtitle")
                    )
                    ->withData([
                        'type'         => 'booking',
                        'booking_id'   => $order->id,
                        'booking_type' => $order->type,
                        'amount'       => $order->total,
                        'origin'       => $pickup,
                        'destination'  => $dropLocation,
                        'sound'        => 'notification_sound',
                        'icon'         => 'ic_notification',
                        'channel_id'   => 'booking_channel',
                    ])
                    ->withAndroidConfig(AndroidConfig::fromArray([
                        'notification' => [
                            'sound'                   => 'notification_sound',
                            'icon'                    => 'ic_notification',
                            'color'                   => '#4CAF50',
                            'channel_id'              => 'booking_channel',
                            'default_sound'           => true,
                            'default_vibrate_timings' => true,
                            'default_light_settings'  => true,
                        ],
                        'priority'     => 'high',
                    ]))
                    ->withApnsConfig(ApnsConfig::fromArray([
                        'payload' => [
                            'aps' => [
                                'sound' => 'notification_sound.wav',
                                'badge' => 1,
                                'alert' => [
                                    'title' => '🚖 New Booking Available!',
                                    'body'  => "$summaryLine · $subtitle",
                                ],
                            ],
                        ],
                    ]));

                $messaging = app('firebase.messaging');
                foreach ($tokens as $tokenIds) {
                    SendPushNotificationJob::dispatch($message, array_values($tokenIds->toArray()))->onQueue('notifications');
                }
            } else {
                return "No valid tokens found";
            }
        } catch (\Exception $e) {
            \Log::error('Firebase notification error: ' . $e->getMessage());
            return "Error: " . $e->getMessage();
        }
    }

    public static function bookingConfirmed($order)
    {
        try {
            $tokens = GoogleNotificationToken::whereNotNull('token')
                ->where('token', '!=', '')
                ->get()
                ->pluck('token')
                ->filter();

            if ($tokens->count()) {
                $tokens = collect($tokens)->chunk(500);
                $pickup = shortAddressV2($order->pickup);
                $drop   = [];
                $city   = $package   = null;

                if (in_array($order->type, ['One Way Trip', 'Round Trip', 'Airport Transfer'])) {
                    foreach ($order->drop as $item) {
                        $drop[] = shortAddressV2($item->drop);
                    }
                } else {
                    $city    = $order->city;
                    $package = $order->package;
                }

                $dropLocation = ! empty($drop) ? end($drop) : ($city ?? 'N/A');
                $summaryLine  = $pickup . " → " . $dropLocation;
                $subtitle     = "Type: {$order->type} • ₹" . number_format($order->total);

                $message = CloudMessage::new ()
                    ->withNotification(Notification::create("🚖 New Booking Available!", "$summaryLine · $subtitle"))
                    ->withData([
                        'type'         => 'booking',
                        'booking_id'   => $order->id,
                        'booking_type' => $order->type,
                        'amount'       => $order->total,
                        'origin'       => $pickup,
                        'destination'  => $dropLocation,
                        'sound'        => 'notification_sound',
                        'icon'         => 'ic_notification',
                        'channel_id'   => 'booking_channel',
                    ])
                    ->withAndroidConfig(AndroidConfig::fromArray([
                        'notification' => [
                            'sound'                   => 'notification_sound',
                            'icon'                    => 'ic_notification',
                            // 'image' => asset('app/img/logo1-1.png'),
                            'color'                   => '#4CAF50',
                            'channel_id'              => 'booking_channel',
                            // Removed 'priority' from notification object
                            'default_sound'           => true,
                            'default_vibrate_timings' => true,
                            'default_light_settings'  => true,
                        ],
                        'priority'     => 'high', // This is correct at the root level
                    ]))
                    ->withApnsConfig(ApnsConfig::fromArray([
                        'payload' => [
                            'aps' => [
                                'sound' => 'notification_sound.wav',
                                'badge' => 1,
                                'alert' => [
                                    'title' => '🚖 New Booking Available!',
                                    'body'  => "$summaryLine · $subtitle",
                                ],
                            ],
                        ],
                    ]));

                $messaging = app('firebase.messaging');
                foreach ($tokens as $tokenIds) {
                    SendPushNotificationJob::dispatch($message, array_values($tokenIds->toArray()))->onQueue('notifications');
                }
            } else {
                return "No valid tokens found";
            }
        } catch (\Exception $e) {
            \Log::error('Firebase notification error: ' . $e->getMessage());
            return "Error: " . $e->getMessage();
        }
    }

    public static function bookingStatusNotification($order = null, $status = null, $userId = null, $messageText = null, $titleText = null)
    {
        try {
            $user = auth()->user() ?? ($userId ? User::find($userId) : null);

            // Resolve status safely
            if (! $status) {
                $status = $order?->status;
            }

            // Order is required for booking-related statuses
            if (! $order && ! in_array($status, ['Admin Message', 'Chat Message', 'Payment Link'])) {
                throw new \Exception('Order is required for status: ' . $status);
            }

            // Fetch tokens
            $tokens = GoogleNotificationToken::whereNotNull('token')
                ->where('token', '!=', '');

            switch ($status) {
                case 'Booking Pending':
                    // $tokens->where('user_id', $order->creator_id);
                    break;

                case 'Booking Confirmed':
                    // $tokens->where('user_id', $order->creator_id);
                    break;

                case 'Booking Accepted':
                    $tokens->whereIn('user_id', [$order->creator_id, $order->partner_id]);
                    break;

                case 'Booking Completed':
                    $tokens->whereIn('user_id', [$order->creator_id, $order->partner_id]);
                    break;

                case 'Booking Cancelled':
                    $tokens->whereIn('user_id', [$order->creator_id, $order->partner_id]);
                    break;

                case 'Trip Started':
                    $tokens->whereIn('user_id', [$order->creator_id, $order->partner_id]);
                    break;

                case 'Trip Ended':
                    $tokens->whereIn('user_id', [$order->creator_id, $order->partner_id]);
                    break;
                case 'Payment Link':
                    $tokens->where('user_id', $userId);
                    break;
                case 'Driver Details Shared':
                    $tokens->where('user_id', $userId);
                    break;
                case 'Booking Offer':
                    $tokens->where('user_id', $userId);
                    break;

                case 'Chat Message':
                    // $userId = 195;
                    $tokens->where('user_id', $userId);
                    break;

                case 'Admin Message':
                    // $userId = 195;
                    // $tokens->where('user_id', $userId);
                    break;

                default:
                    break;
            }

            $tokens = $tokens->pluck('token')->filter();

            if ($tokens->isEmpty()) {
                return "No valid tokens found";
            }

            $tokens = $tokens->chunk(500);

            /* -----------------------------
         | Booking summary (safe)
         |-----------------------------*/
            $pickup = $dropLocation = $summaryLine = $priceText = null;

            if (! in_array($status, ['Admin Message', 'Chat Message'])) {
                $pickup = shortAddressV2($order->pickup);

                if (in_array($order->type, ['One Way Trip', 'Round Trip', 'Airport Transfer'])) {
                    foreach ($order->drop as $item) {
                        $dropLocation = shortAddressV2($item->drop);
                    }
                } else {
                    $dropLocation = $order->city ?? 'N/A';
                }

                $summaryLine = $pickup . " → " . $dropLocation;
                $priceText   = "₹" . number_format($order->total);
            }

            /* -----------------------------
         | Title & subtitle
         |-----------------------------*/
            switch ($status) {
                case 'Booking Pending':
                    $title    = "⏳ Booking Pending";
                    $subtitle = "New booking request • {$priceText}";
                    break;

                case 'Booking Confirmed':
                    $title    = "✅ Booking Confirmed";
                    $subtitle = "Customer confirmed • {$priceText}";
                    break;

                case 'Booking Accepted':
                    $title    = "👍 Booking Accepted";
                    $subtitle = "Driver accepted • {$priceText}";
                    break;

                case 'Booking Completed':
                    $title    = "🏁 Booking Completed";
                    $subtitle = "Trip finished successfully";
                    break;

                case 'Booking Cancelled':
                    $title    = "❌ Booking Cancelled";
                    $subtitle = "Booking has been cancelled";
                    break;

                case 'Trip Started':
                    $title    = "🚗 Trip Started";
                    $subtitle = "Your trip has started";
                    break;

                case 'Trip Ended':
                    $title    = "🏁 Trip Ended";
                    $subtitle = "Trip completed successfully";
                    break;

                case 'Payment Link':
                    $title    = "💰 Payment Required";
                    $subtitle = "Please complete payment";
                    break;

                case 'Driver Details Shared':
                    $title    = "🚖 Driver Details Shared";
                    $subtitle = "Driver info sent to you";
                    break;

                case 'Booking Offer':
                    $title    = "📢 New Booking Offer";
                    $subtitle = "You have received a new offer";
                    break;

                case 'Chat Message':
                    $title    = "💬 Message From " . ($user->first_name ?? 'User');
                    $subtitle = "You have a new message";
                    break;

                case 'Admin Message':
                    $title    = "💬 Admin Notification @ " . $titleText;
                    $subtitle = "You received a new admin message";
                    break;

                default:
                    $title    = "🚖 Booking Update";
                    $subtitle = $priceText ? "{$status} • {$priceText}" : $status;
            }

            // Body
            if (in_array($status, ['Chat Message', 'Admin Message']) && $messageText) {
                $body = $messageText;
            } else {
                $body = "{$summaryLine} · {$subtitle}";
            }

            /* -----------------------------
         | Firebase config
         |-----------------------------*/
            if (in_array($status, ['Chat Message', 'Driver Details Shared'])) {
                $channelId = 'chat_channel';
                $type      = 'chat';
                $sound     = 'chat_notification_sound';
            } else {
                $channelId = 'booking_channel';
                $type      = 'booking';
                $sound     = 'notification_sound';
            }

            if ($status === 'Admin Message') {
                $type = 'notification';
            }

            $message = CloudMessage::new ()
                ->withNotification(Notification::create($title, $body))
                ->withData(
                    $status === 'Admin Message'
                        ? [
                        'type'       => $type,
                        'sound'      => $sound,
                        'icon'       => 'ic_notification',
                        'channel_id' => $channelId,
                    ]
                        : [
                        'type'         => $type,
                        'status'       => $status,
                        'sender_id'    => (string) ($user->id ?? ''),
                        'user_name'    => $user->name ?? '',
                        'user_image'   => $user?->getImage('image', 'x600'),
                        'booking_id'   => (string) $order->id,
                        'booking_type' => $order->type,
                        'amount'       => $order->total,
                        'origin'       => $pickup,
                        'destination'  => $dropLocation,
                        'sound'        => $sound,
                        'icon'         => 'ic_notification',
                        'channel_id'   => $channelId,
                    ]
                );

            foreach ($tokens as $tokenChunk) {
                SendPushNotificationJob::dispatch(
                    $message,
                    array_values($tokenChunk->toArray())
                )->onQueue('notifications');
            }

        } catch (\Exception $e) {
            \Log::error('Firebase notification error: ' . $e->getMessage());
            return "Error: " . $e->getMessage();
        }
    }

    public static function bookingStatusNotification26($order = null, $status = null, $userId = null, $messageText = null, $titleText = null)
    {
        try {
            $user = auth()->user();
            // Fetch all valid tokens
            $tokens = GoogleNotificationToken::whereNotNull('token')
                ->where('token', '!=', '');
            // if (! $status && $status != "Admin Message") {
            //     $status = $order->status;
            // }
            if (! $status || $status !== "Admin Message") {
                $status = $order?->status;
            }
            switch ($status) {
                case 'Booking Pending':
                    $tokens->where('user_id', $order->creator_id);
                    break;

                case 'Booking Confirmed':
                    $tokens->where('user_id', $order->creator_id);
                    break;

                case 'Booking Accepted':
                    $tokens->whereIn('user_id', [$order->creator_id, $order->partner_id]);
                    break;

                case 'Booking Completed':
                    $tokens->whereIn('user_id', [$order->creator_id, $order->partner_id]);
                    break;

                case 'Booking Cancelled':
                    $tokens->whereIn('user_id', [$order->creator_id, $order->partner_id]);
                    break;

                case 'Trip Started':
                    $tokens->whereIn('user_id', [$order->creator_id, $order->partner_id]);
                    break;

                case 'Trip Ended':
                    $tokens->whereIn('user_id', [$order->creator_id, $order->partner_id]);
                    break;
                case 'Payment Link':
                    $tokens->where('user_id', $userId);
                    break;
                case 'Driver Details Shared':
                    $tokens->where('user_id', $userId);
                    break;
                case 'Booking Offer':
                    $tokens->where('user_id', $userId);
                    break;

                case 'Chat Message':
                    // $userId = 195;
                    $tokens->where('user_id', $userId);
                    break;

                case 'Admin Message':
                    // $userId = 195;
                    // $tokens->where('user_id', $userId);
                    break;

                default:
                    break;
            }

            $tokens = $tokens->pluck('token')->filter();

            if ($tokens->isEmpty()) {
                return "No valid tokens found";
            }

            $tokens = collect($tokens)->chunk(500);

            if ($status == "Admin Message") {

            } else {
                // Common pickup/drop logic
                $pickup = shortAddressV2($order->pickup);
                $drop   = [];
                $city   = $package   = null;

                if (in_array($order->type, ['One Way Trip', 'Round Trip', 'Airport Transfer'])) {
                    foreach ($order->drop as $item) {
                        $drop[] = shortAddressV2($item->drop);
                    }
                } else {
                    $city    = $order->city;
                    $package = $order->package;
                }

                $dropLocation = ! empty($drop) ? end($drop) : ($city ?? 'N/A');
                $summaryLine  = $pickup . " → " . $dropLocation;

                // FIXED MISSING VARIABLE
                $priceText = "₹" . number_format($order->total);
            }

            /**
             * -----------------------------------------------
             * STATUS-BASED TITLE + SUBTITLE
             * -----------------------------------------------
             */
            switch ($status) {

                case 'Booking Pending':
                    $title    = "⏳ Booking Pending";
                    $subtitle = "A new booking request has been received • {$priceText}";
                    break;

                case 'Booking Confirmed':
                    $title    = "✅ Booking Confirmed";
                    $subtitle = "Customer confirmed the booking • {$priceText}";
                    break;

                case 'Booking Accepted':
                    $title    = "👍 Booking Accepted";
                    $subtitle = "Driver accepted the booking • {$priceText}";
                    break;

                case 'Booking Completed':
                    $title    = "🏁 Booking Completed";
                    $subtitle = "Trip finished successfully";
                    break;

                case 'Booking Cancelled':
                    $title    = "❌ Booking Cancelled";
                    $subtitle = "This booking has been cancelled";
                    break;

                case 'Trip Started':
                    $title    = "🚗 Trip Started";
                    $subtitle = "Your trip has officially begun";
                    break;

                case 'Trip Ended':
                    $title    = "🏁 Trip Completed";
                    $subtitle = "Your trip has successfully ended";
                    break;

                case 'Payment Link':
                    $title    = "💰 Payment Required";
                    $subtitle = "A payment link has been sent to you";
                    break;

                case 'Driver Details Shared':
                    $title    = "🚖 Driver Details Shared";
                    $subtitle = "Driver's details have been shared with you";
                    break;

                case 'Booking Offer':
                    $title    = "📢 New Booking Offer";
                    $subtitle = "A new offer is available for your booking";
                    break;

                case 'Chat Message':
                    $title    = "💬 Message From " . $user->first_name;
                    $subtitle = "You have received a new message";
                    break;

                case 'Admin Message':
                    $title    = "💬 Admin Notification @ " . $titleText;
                    $subtitle = "You have received a new admin message";
                    break;

                default:
                    $title    = "🚖 Booking Update";
                    $subtitle = "{$status} • {$priceText}";
                    break;
            }

            // Compose final notification body
            if (in_array($status, ['Chat Message', 'Admin Message']) && $messageText) {
                $body = $messageText;
            } else {
                $body = "{$summaryLine} · {$subtitle}";
            }

            /**
             * -----------------------------------------------
             * FIREBASE MESSAGE
             * -----------------------------------------------
             */
            if (in_array($status, ['Chat Message', 'Driver Details Shared'])) {
                $channelId = 'chat_channel';
                $type      = 'chat';
                $sound     = 'chat_notification_sound';
            } else {
                $channelId = 'booking_channel';
                $type      = 'booking';
                $sound     = 'notification_sound';
            }
            if ($status == "Admin Message") {
                $type = 'notification';
            }
            $message = CloudMessage::new ()
                ->withNotification(
                    Notification::create($title, $body)
                )
                ->withData($status == "Admin Message" ? [
                    'type'       => $type,
                    'sound'      => $sound,
                    'icon'       => 'ic_notification',
                    'channel_id' => $channelId,
                ] : [
                    'type'         => $type,
                    'status'       => $order->status,
                    'sender_id'    => $user->id,
                    'user_name'    => $user->name,
                    'user_image'   => $user->getImage('image', 'x600'),
                    'user_phone'   => $user->phone,
                    'booking_id'   => (string) $order->id,
                    'booking_type' => $order->type,
                    'amount'       => $order->total,
                    'origin'       => $pickup,
                    'destination'  => $dropLocation,
                    'sound'        => $sound,
                    'icon'         => 'ic_notification',
                    'channel_id'   => $channelId,
                ])
                ->withAndroidConfig(AndroidConfig::fromArray([
                    'notification' => [
                        'sound'                   => $sound,
                        'icon'                    => 'ic_notification',
                        'color'                   => '#4CAF50',
                        'channel_id'              => $channelId,
                        'default_sound'           => true,
                        'default_vibrate_timings' => true,
                        'default_light_settings'  => true,
                    ],
                    'priority'     => 'high',
                ]))
                ->withApnsConfig(ApnsConfig::fromArray([
                    'payload' => [
                        'aps' => [
                            'sound' => $sound . '.wav',
                            'badge' => 1,
                            'alert' => [
                                'title' => $title,
                                'body'  => $body,
                            ],
                        ],
                    ],
                ]));
            $messaging = app('firebase.messaging');
            foreach ($tokens as $tokenIds) {
                SendPushNotificationJob::dispatch(
                    $message,
                    array_values($tokenIds->toArray())
                )->onQueue('notifications');
            }

        } catch (\Exception $e) {
            \Log::error('Firebase notification error: ' . $e->getMessage());
            return "Error: " . $e->getMessage();
        }
    }

    public static function bookingStatusNotificationTest($order, $status = null)
    {
        try {
            // Fetch all valid tokens
            $tokens = GoogleNotificationToken::whereNotNull('token')->where('user_id', 195)
                ->where('token', '!=', '');
            if (! $status) {
                $status = $order->status;
            }
            // switch ($status) {
            //     case 'Booking Pending':
            //         $tokens->where('user_id', $order->creator_id);
            //         break;

            //     case 'Booking Confirmed':
            //         $tokens->where('user_id', $order->creator_id);
            //         break;

            //     case 'Booking Accepted':
            //         $tokens->whereIn('user_id', [$order->creator_id, $order->partner_id]);
            //         break;

            //     case 'Booking Completed':
            //         $tokens->whereIn('user_id', [$order->creator_id, $order->partner_id]);
            //         break;

            //     case 'Booking Cancelled':
            //         $tokens->whereIn('user_id', [$order->creator_id, $order->partner_id]);
            //         break;

            //     case 'Trip Started':
            //         $tokens->whereIn('user_id', [$order->creator_id, $order->partner_id]);
            //         break;

            //     case 'Trip Ended':
            //         $tokens->whereIn('user_id', [$order->creator_id, $order->partner_id]);
            //         break;

            //     default:
            //         break;
            // }

            $tokens = $tokens->pluck('token')->filter();

            if ($tokens->isEmpty()) {
                return "No valid tokens found";
            }

            $tokens = collect($tokens)->chunk(500);

            // Common pickup/drop logic
            $pickup = shortAddressV2($order->pickup);
            $drop   = [];
            $city   = $package   = null;

            if (in_array($order->type, ['One Way Trip', 'Round Trip', 'Airport Transfer'])) {
                foreach ($order->drop as $item) {
                    $drop[] = shortAddressV2($item->drop);
                }
            } else {
                $city    = $order->city;
                $package = $order->package;
            }

            $dropLocation = ! empty($drop) ? end($drop) : ($city ?? 'N/A');
            $summaryLine  = $pickup . " → " . $dropLocation;

            // FIXED MISSING VARIABLE
            $priceText = "₹" . number_format($order->total);

            /**
             * -----------------------------------------------
             * STATUS-BASED TITLE + SUBTITLE
             * -----------------------------------------------
             */
            switch ($status) {

                case 'Booking Pending':
                    $title    = "⏳ Booking Pending";
                    $subtitle = "A new booking request has been received • {$priceText}";
                    break;

                case 'Booking Confirmed':
                    $title    = "✅ Booking Confirmed";
                    $subtitle = "Customer confirmed the booking • {$priceText}";
                    break;

                case 'Booking Accepted':
                    $title    = "👍 Booking Accepted";
                    $subtitle = "Driver accepted the booking • {$priceText}";
                    break;

                case 'Booking Completed':
                    $title    = "🏁 Booking Completed";
                    $subtitle = "Trip finished successfully";
                    break;

                case 'Booking Cancelled':
                    $title    = "❌ Booking Cancelled";
                    $subtitle = "This booking has been cancelled";
                    break;

                case 'Trip Started':
                    $title    = "🚗 Trip Started";
                    $subtitle = "Your trip has officially begun";
                    break;

                case 'Trip Ended':
                    $title    = "🏁 Trip Completed";
                    $subtitle = "Your trip has successfully ended";
                    break;

                case 'Payment Link':
                    $title    = "💰 Payment Required";
                    $subtitle = "A payment link has been sent to you";
                    break;

                default:
                    $title    = "🚖 Booking Update";
                    $subtitle = "{$status} • {$priceText}";
                    break;
            }

            // Compose final notification body
            $body = "{$summaryLine} · {$subtitle}";

            /**
             * -----------------------------------------------
             * FIREBASE MESSAGE
             * -----------------------------------------------
             */
            $message = CloudMessage::new ()
                ->withNotification(
                    Notification::create($title, $body)
                )
                ->withData([
                    'type'         => 'booking',
                    'status'       => $order->status,
                    'booking_id'   => (string) $order->id,
                    'booking_type' => $order->type,
                    'amount'       => $order->total,
                    'origin'       => $pickup,
                    'destination'  => $dropLocation,
                    'sound'        => 'notification_sound',
                    'icon'         => 'ic_notification',
                    'channel_id'   => 'booking_channel',
                ])
                ->withAndroidConfig(AndroidConfig::fromArray([
                    'notification' => [
                        'sound'                   => 'notification_sound',
                        'icon'                    => 'ic_notification',
                        'color'                   => '#4CAF50',
                        'channel_id'              => 'booking_channel',
                        'default_sound'           => true,
                        'default_vibrate_timings' => true,
                        'default_light_settings'  => true,
                    ],
                    'priority'     => 'high',
                ]))
                ->withApnsConfig(ApnsConfig::fromArray([
                    'payload' => [
                        'aps' => [
                            'sound' => 'notification_sound.wav',
                            'badge' => 1,
                            'alert' => [
                                'title' => $title,
                                'body'  => $body,
                            ],
                        ],
                    ],
                ]));

            $messaging = app('firebase.messaging');

            foreach ($tokens as $tokenIds) {
                $result    = $messaging->sendMulticast($message, array_values($tokenIds->toArray()));
                $results[] = [
                    'success_count' => $result->successes()->count(),
                    'failure_count' => $result->failures()->count(),
                ];
                dd($results);
            }

        } catch (\Exception $e) {
            \Log::error('Firebase notification error: ' . $e->getMessage());
            return "Error: " . $e->getMessage();
        }
    }

    public static function testMessage()
    {
        $tokens = GoogleNotificationToken::whereIn('user_id', [195])->get()->pluck('token');

        if ($tokens->count()) {
            $tokens  = collect($tokens)->chunk(500);
            $message = CloudMessage::new ()
                ->withNotification(Notification::create("New Booking", "Agra to Delhi - Rs. 6474"))
                ->withAndroidConfig(AndroidConfig::fromArray([
                    'notification' => [
                        'sound'                   => 'notification_sound', // Custom sound file name (without extension)
                        'icon'                    => 'ic_notification',    // Custom icon name
                        'color'                   => '#4CAF50',            // Brand color
                        'channel_id'              => 'booking_channel',    // Custom channel ID
                        'priority'                => 'high',
                        'default_sound'           => true,
                        'default_vibrate_timings' => true,
                        'default_light_settings'  => true,
                    ],
                    'priority'     => 'high',
                ]))
                ->withApnsConfig(ApnsConfig::fromArray([
                    'payload' => [
                        'aps' => [
                            'sound' => 'notification_sound.wav', // iOS sound file
                            'badge' => 1,
                            'alert' => [
                                'title' => 'New Booking',
                                'body'  => 'Agra to Delhi - Rs. 6474',
                            ],
                        ],
                    ],
                ]));

            $messaging = app('firebase.messaging');

            $results = [];

            foreach ($tokens as $tokenIds) {
                $result    = $messaging->sendMulticast($message, array_values($tokenIds->toArray()));
                $results[] = [
                    'success_count' => $result->successes()->count(),
                    'failure_count' => $result->failures()->count(),
                ];
                dd($results);
            }

            return $results;
        } else {
            return "Token not found";
        }
    }

    public static function sendMessage($message)
    {
        try {

            // $appAuth = Firebase::project('app')->auth();
            // dd($appAuth);

            $credential = new ServiceAccountCredentials(
                "https://www.googleapis.com/auth/firebase.messaging",
                json_decode(file_get_contents(storage_path("choose-a-taxi-a4ae1-firebase-adminsdk-wi553-1b9d148882.json")), true)
            );

            $token  = $credential->fetchAuthToken(HttpHandlerFactory::build());
            $client = new \GuzzleHttp\Client();
            $client->request('POST', "https://fcm.googleapis.com/v1/projects/choose-a-taxi-a4ae1/messages:send", [
                'headers' => [
                    'Content-Type'  => 'application/json',
                    'Authorization' => $token['token_type'] . ' ' . $token['access_token'],
                ],
                'json'    => [
                    "message" => $message,
                ],
            ]);
            // if ($response->getStatusCode() == 200) {
            //     return "";
            // }

        } catch (\Exception $e) {
            // dd($e->getMessage());
            // return $e->getMessage();
        }
    }

}
