<?php

namespace App\Http\Controllers\Api\V2;

use AppHttpControllersController;

class StaticController extends Controller
{
    public function privacyPolicy()
    {
        try {
            $data['content'] = view('api.v1.privacy-policy')->render();
            $message = "Privacy policy content.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function refundPolicy()
    {
        try {
            $data['content'] = view('api.v1.refund-policy')->render();
            $message = "Refund policy content.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function termsAndConditions()
    {
        try {
            $data['content'] = view('api.v1.terms-and-conditions')->render();
            $message = "Terms and conditions content.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function helpAndSupport()
    {
        try {
            $data['content'] = view('api.v1.help-and-support')->render();

            $message = "Help and support content.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}