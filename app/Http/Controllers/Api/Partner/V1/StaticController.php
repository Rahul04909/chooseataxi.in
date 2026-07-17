<?php

namespace App\Http\Controllers\Api\Partner\V1;

use App\Http\Controllers\Controller;

class StaticController extends Controller
{
    public function penaltyPolicy()
    {
        try {
            $data['content'] = view('api.partner.penalty-policy')->render();
            $message = "Penalty policy content.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
    public function privacyPolicy()
    {
        try {
            $data['content'] = view('api.partner.privacy-policy')->render();
            $message = "Privacy policy content.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function rewardsPolicy()
    {
        try {
            $data['content'] = view('api.partner.rewards-policy')->render();
            $message = "Rewards policy content.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function refundPolicy()
    {
        try {
            $data['content'] = view('api.partner.refund-policy')->render();
            $message = "Refund policy content.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function termsAndConditions()
    {
        try {
            $data['content'] = view('api.partner.terms-and-conditions')->render();
            $message = "Terms and conditions content.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function termsOfBooking()
    {
        try {
            $data['content'] = view('api.partner.terms-of-booking')->render();
            $message = "Terms of booking";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function helpAndSupport()
    {
        try {
            $data['content'] = "Hi Partner, Please contact our team if you facing any problem.";
            $data['phone'] = [
                [
                    'name' => 'Manish',
                    'label' => '805 860 2516',
                    'number' => 8058602516,
                ],
                [
                    'name' => 'Manish 2',
                    'label' => '805 860 2516',
                    'number' => 8058602516,
                ],
            ];
            $data['whatsapp'] = [
                [
                    'text' => 'Hello ' . config('app.name'),
                    'name' => 'Manish',
                    'label' => '805 860 2516',
                    'number' => 918058602516,
                ],
                [
                    'text' => 'Hello ' . config('app.name'),
                    'name' => 'Manish 2',
                    'label' => '805 860 2516',
                    'number' => 918058602516,
                ],
            ];
            $data['email'] = [
                [
                    'name' => 'Manish',
                    'address' => 'info@chooseataxi.in',
                ],
                [
                    'name' => 'Manish 2',
                    'address' => 'info@chooseataxi.in',
                ],
            ];
            $data['address'] = [
                [
                    'name' => 'Delhi Office',
                    'address' => 'Delhi',
                ],
                [
                    'name' => 'Gurugram Office',
                    'address' => 'Gurugram',
                ],
            ];

            $message = "Help and support content.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
