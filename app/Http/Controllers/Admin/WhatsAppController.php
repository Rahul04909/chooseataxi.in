<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Netflie\WhatsAppCloudApi\WhatsAppCloudApi;
use Netflie\WhatsAppCloudApi\WebHook;
use Netflie\WhatsAppCloudApi\Message\Template\Component;

class WhatsAppController extends Controller
{
    public $whatsapp_cloud_api;
    public $webhook;

    public function __construct()
    {
        $this->whatsapp_cloud_api = new WhatsAppCloudApi([
            'from_phone_number_id' => env('WhATSAPP_PHONE_ID'),
            'access_token' => env('WhATSAPP_TOKEN'),
        ]);

        $this->webhook = new WebHook();
    }

    public function template()
    {
        dd($this->whatsapp_cloud_api->sendTemplate('8359995767', 'hello_world', 'en_US'));
    }

    public function templateWithVariables()
    {

        $component_header = [];

        $component_body = [
            [
                'type' => 'text',
                'text' => '*Amit*',
            ],
            [
                'type' => 'text',
                'text' => '*BT736843*',
            ],
        ];

        $component_buttons = [
            // [
            //     'type' => 'button',
            //     'sub_type' => 'quick_reply',
            //     'index' => 0,
            //     'parameters' => [
            //         [
            //             'type' => 'text',
            //             'text' => 'Yes',
            //         ]
            //     ]
            // ],
            // [
            //     'type' => 'button',
            //     'sub_type' => 'quick_reply',
            //     'index' => 1,
            //     'parameters' => [
            //         [
            //             'type' => 'text',
            //             'text' => 'No',
            //         ]
            //     ]
            // ]
        ];

        $components = new Component($component_header, $component_body, $component_buttons);

        dd(
            $this->whatsapp_cloud_api->sendTemplate('9911961806', 'alert_for_new_bookings', 'en_US', $components)
        );

    }

    public function component()
    {
        $component_header = [];

        $component_body = [
            [
                'type' => 'text',
                'text' => '*Mr Jones*',
            ],
        ];

        $component_buttons = [
            [
                'type' => 'button',
                'sub_type' => 'quick_reply',
                'index' => 0,
                'parameters' => [
                    [
                        'type' => 'text',
                        'text' => 'Yes',
                    ]
                ]
            ],
            [
                'type' => 'button',
                'sub_type' => 'quick_reply',
                'index' => 1,
                'parameters' => [
                    [
                        'type' => 'text',
                        'text' => 'No',
                    ]
                ]
            ]
        ];

        $components = new Component($component_header, $component_body, $component_buttons);

        dd($this->whatsapp_cloud_api->sendTemplate('8359995767', 'sample_issue_resolution', 'en_US', $components));
    }

    public function custom()
    {
        // Need one reply
        dd($this->whatsapp_cloud_api->sendTextMessage('8359995767', 'Hi Amit, We have new booking #BT768686. Do you want to accept?'));
    }

    public function webhookVerification()
    {
        echo $this->webhook->verify($_GET, "yOARqRLLxaKi1WyQLL1YYP33Golm");
    }

    public function webhookNotifications()
    {
        define('STDOUT', fopen('php://stdout', 'w'));

        $payload = file_get_contents('php://input');
        fwrite(STDOUT, print_r($payload, true) . "\n");

        // Instantiate the Webhook super class.
        fwrite(STDOUT, print_r($this->webhook->read(json_decode($payload, true)), true) . "\n");

    }
}