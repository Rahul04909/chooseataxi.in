<?php
namespace App\Http\Controllers\Www;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Collection;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $data['page']    = getPage('Home');
        $data['aboutUs'] = getPage('About us');

        $data['products'] = Product::getListingQuery($request)
            ->limit(4)
            ->get();

        $data['collections'] = Collection::where('status', 'Active')->whereNull('parent_id')
            ->orderBy('position', 'asc')
            ->limit(4)
            ->get();

        $data['blogs'] = Blog::where('status', 'Active')
            ->orderBy('position', 'asc')
            ->limit(5)
            ->get();

        return getView('www.home', $data);
    }
}