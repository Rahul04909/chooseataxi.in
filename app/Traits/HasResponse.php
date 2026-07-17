<?php
/**
 *
 * @category zStarter
 *
 * @ref zCURD
 * @author  Defenzelite <hq@defenzelite.com>
 * @license https://www.defenzelite.com Defenzelite Private Limited
 * @version <zStarter: 1.1.0>
 * @link    https://www.defenzelite.com
 */

namespace App\Traits;

trait HasResponse
{

    public $responseReason;

    public function responseReason($type)
    {
        $this->responseReason = $type;
        return $this;
    }

    /**
     * @param $data
     * @param int $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    public function success($data, $message = "success", $page = null, $statusCode = 200, $custom = false)
    {
        if ($custom) {
            return response($data, $statusCode);
        }
        if ($page == null) {
            return response(['success' => true, 'message' => $message, 'data' => $data, 'reason' => $this->responseReason], $statusCode);
        } else {
            return response(['message' => $message, 'data' => $data, 'page' => $page, 'success' => true, 'reason' => $this->responseReason], $statusCode);
        }

    }

    /**
     * @param string $message
     * @param int $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    public function successMessage($message, $statusCode = 200)
    {
        return response(['success' => true, 'message' => $message, 'reason' => $this->responseReason], $statusCode);
    }

    /**
     * @param $message
     * @param int $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    public function error($message, $statusCode = 500)
    {
        return response(['success' => false, 'message' => $message, 'reason' => $this->responseReason], $statusCode);
    }

    /**
     * Return redirect user to provided route
     * with provided status and message
     *
     * @param string $route
     * @param string $status
     * @param string $message
     * @return \Illuminate\Http\RedirectResponse
     */
    public function redirect($route, string $status, string $message)
    {
        return redirect($route)->with($status, $message);
    }

    /**
     * Return redirect user to provided route
     * with success message
     *
     * @param string $route
     * @param string|null $message
     * @return \Illuminate\Http\RedirectResponse
     */
    public function redirectSuccess(string $route, ?string $message = 'Operation was successful!')
    {
        return $this->redirect($route, 'success', $message);
    }

    /**
     * Return redirect user to provided route
     * with error message
     *
     * @param string $route
     * @param string|null $message
     * @return \Illuminate\Http\RedirectResponse
     */
    public function redirectError(string $route, ?string $message = 'Operation was unsuccessful!')
    {
        return $this->redirect($route, 'error', $message);
    }

    /**
     * Return redirect user to previous route
     * with success message
     *
     * @param string|null $message
     * @return \Illuminate\Http\RedirectResponse
     */
    public function backSuccess(?string $message = 'Operation was successful!')
    {
        return back()->with('success', $message);
    }

    /**
     * Return redirect user to previous route
     * with error message
     *
     * @param string|null $message
     * @return \Illuminate\Http\RedirectResponse
     */
    public function backError(?string $message = 'Operation was unsuccessful!')
    {
        return back()->with('error', $message);
    }
}
