<?php
namespace App\Http\Controllers\Api\Partner\V2;

use App\Http\Controllers\Controller;

class StaticController extends Controller
{
    public function penaltyPolicy()
    {
        try {
            $data['content'] = view('api.partner.penalty-policy-new')->render();
            $message         = "Penalty policy content.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
    public function privacyPolicy()
    {
        try {
            $data['content'] = view('api.partner.privacy-policy')->render();
            $message         = "Privacy policy content.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function rewardsPolicy()
    {
        try {
            $data['content'] = view('api.partner.rewards-policy')->render();
            $message         = "Rewards policy content.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function refundPolicy()
    {
        try {
            $data['content'] = view('api.partner.refund-policy')->render();
            $message         = "Refund policy content.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function termsAndConditions()
    {
        try {
            $data['content'] = view('api.partner.terms-and-conditions')->render();
            $message         = "Terms and conditions content.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function termsOfBooking()
    {
        try {
            $data['content'] = view('api.partner.terms-of-bookings')->render();
            $message         = "Terms of booking";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function helpAndSupport()
    {
        try {
            $data['content'] = "Hi Partner, Please contact our team if you facing any problem.";
            $data['phone']   = [
                [
                    'name'   => 'Manish',
                    'label'  => '805 860 2516',
                    'number' => 8058602516,
                ],
                [
                    'name'   => 'Manish 2',
                    'label'  => '805 860 2516',
                    'number' => 8058602516,
                ],
            ];
            $data['whatsapp'] = [
                [
                    'text'   => 'Hello ' . config('app.name'),
                    'name'   => 'Manish',
                    'label'  => '805 860 2516',
                    'number' => 918058602516,
                ],
                [
                    'text'   => 'Hello ' . config('app.name'),
                    'name'   => 'Manish 2',
                    'label'  => '805 860 2516',
                    'number' => 918058602516,
                ],
            ];
            $data['email'] = [
                [
                    'name'    => 'Manish',
                    'address' => 'info@chooseataxi.in',
                ],
                [
                    'name'    => 'Manish 2',
                    'address' => 'info@chooseataxi.in',
                ],
            ];
            $data['address'] = [
                [
                    'name'    => 'Delhi Office',
                    'address' => 'Delhi',
                ],
                [
                    'name'    => 'Gurugram Office',
                    'address' => 'Gurugram',
                ],
            ];

            $message = "Help and support content.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function inviteAFriend()
    {
        try {

            $data['heading']          = "Share the Love ❤️";
            $data['tagline']          = "Invite your friends to join and both of you get rewards!";
            $data['description']      = "Your Referral Code";
            $data['image']            = asset('app/img/logo.png');
            $data['referral_code']    = "CAT" . auth()->user()->id;
            $data['referral_message'] = "Hey! Check out this awesome app I've been using. Download it and use my code *" . $data['referral_code'] . "* to get a reward!\n👉 https://play.google.com/store/apps/details?id=in.chooseataxi.partner&hl=en";

            $message = "Invite a friend content.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function appInfo()
    {
        try {

            $data['heading'] = "Choose A Taxi";
            $data['tagline'] = "Taxi Booking Platform for all over india!";

            $data['description'] = 'We pride ourselves on providing convenient and reliable online cab booking services in India. "Choose A Taxi/" is offering One Way Trips, Round trips, Airport transfer, Local city, and Hourly basis. Booking your ride with Choose A Taxi is simple and quick.';

            $data['image'] = asset('app/img/logo.png');

            $data['website']   = "https://chooseataxi.in/";
            $data['facebook']  = 'https://facebook.com/';
            $data['instagram'] = 'https://instagram.com/';
            $data['linkedin']  = 'https://linkedin.com/';
            $data['twitter']   = 'https://twitter.com/';

            $message = "App info content.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
