<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Collection;
use App\Models\Color;
use App\Models\Material;
use App\Models\Media;
use App\Models\Product;
use App\Models\ProductFrequentlyAskedQuestion;
use App\Models\ProductYoutubeVideo;
use App\Models\ServiceCity;
use App\Models\Size;
use App\Models\Tag;
use App\Models\Type;
use App\Models\User;
use Carbon\Carbon;
use Excel;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;
    public $segment;

    public function __construct()
    {
        $this->sn      = "Car";
        $this->pn      = "Cars";
        $this->rpn     = "products";
        $this->itm     = "product";
        $this->itms    = "products";
        $this->segment = request()->segment(config('app.env') == 'local' ? 2 : 2);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {

        $products = Product::query();

        if (! empty($request->search)) {
            $request->search = trim($request->search);
            $products->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('tag_line', 'like', '%' . $request->search . '%');
            });
        }

        if (! empty($request->status)) {
            $products->where('status', $request->status);
        }

        $products->where('booking', 'No')->whereNull('parent_id')->orderBy('id', 'desc');

        return $products;
    }
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string',
            'status' => 'nullable|in:Active,Inactive',
        ]);

        try {
            // return DB::getSchemaBuilder()->getColumnListing('products');

            // foreach (Product::all() as $item) {
            //     $item->slug = str_replace("best-best-", "best-", $item->slug);
            //     $item->save();

            // }
            // foreach (Collection::all() as $item) {
            //     $item->slug = str_replace("best-best-", "best-", $item->slug);

            //     $item->save();
            // }
            $data['tnm']  = $this->pn;
            $data['btnm'] = $this->sn;
            $data['rnm']  = $this->rpn;

            $data[$this->itms] = $this->_getQuery($request)->paginate($request->limit ? $request->limit : config('app.records_limit'));

            $data['totalRecords'] = $this->_getQuery($request)->count();

            if (request()->ajax() && $request->ax) {
                return view('admin.' . $this->rpn . '.pagination', $data)->render();
            } else {
                return view('admin.' . $this->rpn . '.index', $data);
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function create()
    {
        $data['tnm']           = strtolower($this->sn);
        $data['rnm']           = $this->rpn;
        $data['collections']   = Collection::whereNull('parent_id')->orderBy('name', 'asc')->get();
        $data['products']      = Product::orderBy('name', 'asc')->get();
        $data['brands']        = Brand::orderBy('name', 'asc')->get();
        $data['tags']          = Tag::orderBy('name', 'asc')->get();
        $data['types']         = Type::orderBy('name', 'asc')->get();
        $data['sizes']         = Size::orderBy('name', 'asc')->get();
        $data['colors']        = Color::orderBy('name', 'asc')->get();
        $data['materials']     = Material::orderBy('name', 'asc')->get();
        $data['serviceCities'] = ServiceCity::orderBy('name', 'asc')->get();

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
        $request->validate([
            'name'     => 'required|string',
            'type'     => 'required|string',
            'tag_line' => 'nullable|max:255',
        ]);
        try {
            $request->mrp = $request->mrp >= $request->price ? $request->mrp : $request->price;
            $inputs       = [
                'name'                     => $request->name,
                'menu_name'                => $request->name,
                'vehicle_no'               => $request->vehicle_no,
                'cancellation'             => $request->cancellation,
                'slug'                     => $request->slug,
                'tag_line'                 => $request->tag_line,
                'description'              => $request->description,
                'extra_per_km'             => $request->extra_per_km,
                'compare_price_per_km'     => $request->compare_price_per_km,
                'price_per_km'             => $request->price_per_km,
                'minimum_km'               => $request->minimum_km,
                'app_extra_per_km'         => $request->app_extra_per_km,
                'app_compare_price_per_km' => $request->app_compare_price_per_km,
                'app_price_per_km'         => $request->app_price_per_km,
                'app_minimum_km'           => $request->app_minimum_km,
                'app_minimum_fare'         => $request->app_minimum_fare,
                'type'                     => $request->type,
                'parking'                  => $request->parking,
                'driver_allowance'         => $request->driver_allowance,
                'night_charges'            => $request->night_charges,
                'tax'                      => $request->tax,
                'toll'                     => $request->toll,
                'total_seats'              => $request->total_seats,
                'minimum_fare'             => $request->minimum_fare,
                'size_id'                  => $request->size_id,
                'color_id'                 => $request->color_id,
                'material_id'              => $request->material_id,
                'has_timer'                => $request->has_timer,
                'timer_start_date'         => $request->timer_start_date,
                'timer_start_time'         => $request->timer_start_time,
                'timer_end_date'           => $request->timer_end_date,
                'timer_end_time'           => $request->timer_end_time,
                'has_shipping'             => $request->has_shipping,
                'width'                    => $request->width,
                'height'                   => $request->height,
                'breadth'                  => $request->breadth,
                'weight'                   => $request->weight,
                'position'                 => $request->position ?? 0,
                'views'                    => $request->views,
                'liked'                    => $request->liked,
                'meta_title'               => $request->meta_title,
                'meta_keywords'            => $request->meta_keywords,
                'meta_description'         => $request->meta_description,
                'has_faqs'                 => $request->has_faqs,
                'has_youtube_videos'       => $request->has_youtube_videos,
                'has_reviews'              => $request->has_reviews,
                'status'                   => $request->status,
                'parent_id'                => $request->parent_id,
                'brand_id'                 => $request->brand_id,
                'user_id'                  => auth()->user()->id,
            ];
            if ($request->id) {
                unset($inputs['position']);
            }
            $product = Product::updateOrCreate(
                ['id' => $request->id],
                $inputs
            );
            $product->collections()->syncWithPivotValues($request->collection_ids, ['type' => 'Collection']);
            $product->tags()->syncWithPivotValues($request->tag_ids, ['type' => 'Tag']);
            $product->types()->syncWithPivotValues($request->type_ids, ['type' => 'Type']);
            $product->similarProducts()->syncWithPivotValues($request->product_ids, ['type' => 'Similar Product']);
            $product->serviceCities()->syncWithPivotValues($request->service_city_ids, ['type' => 'Service City']);
            // $product->packages()->syncWithPivotValues($request->user_ids, ['type' => 'Package']);
            if ($request->id > 0) {
                ProductFrequentlyAskedQuestion::where('product_id', $product->id)->delete();
                ProductYoutubeVideo::where('product_id', $product->id)->delete();
                if (! empty($request->delete_image_ids)) {
                    $media = Media::whereIn('id', $request->delete_image_ids)->get();
                    if ($media->count()) {
                        foreach ($media as $image) {
                            $model = $image->model_type::find($image->model_id);
                            if (! empty($model)) {
                                $model->deleteMedia($image->id);
                            }
                        }
                    }
                }
            }

            $inputs = [];
            $now    = Carbon::now()->toDateTimeString();

            if (! empty($request->questions)) {
                for ($i = 0; $i < count($request->questions); $i++) {
                    if ($request->questions[$i] && $request->answers[$i]) {
                        $inputs[] = [
                            'product_id' => $product->id,
                            'question'   => $request->questions[$i],
                            'answer'     => $request->answers[$i],
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                }
                if (count($inputs)) {
                    ProductFrequentlyAskedQuestion::insert($inputs);
                    $inputs = [];
                }
            }

            if (! empty($request->youtube_videos)) {

                for ($i = 0; $i < count($request->youtube_videos); $i++) {

                    $youtubeLink = explode("&", str_replace('https://www.youtube.com/watch?v=', 'https://www.youtube.com/embed/', str_replace(
                        'https://youtu.be',
                        'https://www.youtube.com/embed',
                        $request->youtube_videos[$i]
                    )))[0];
                    if (! empty($youtubeLink)) {
                        $inputs[] = [
                            'product_id' => $product->id,
                            'url'        => $youtubeLink,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                }

                if (count($inputs)) {
                    ProductYoutubeVideo::insert($inputs);
                    $inputs = [];
                }
            }

            $newSequenceMediaIds = ! empty($request->media_ids) ? $request->media_ids : [];

            if ($request->hasFile('images')) {
                $fileAdders = $product->addMultipleMediaFromRequest(['images'])->each(function ($fileAdder) {
                    if (config('app.media_upload') == "s3") {
                        $fileAdder->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('images', 's3');
                    } else {
                        $fileAdder->toMediaCollection('images');
                    }
                });

                $newSequenceMediaIds = array_unique(array_merge($newSequenceMediaIds, $product->getMedia('images')->pluck('id')->toArray()));
            }

            if (! empty($newSequenceMediaIds)) {
                foreach (Media::whereIn('id', $newSequenceMediaIds)->orderByRaw('FIELD(id, ' . implode(", ", $newSequenceMediaIds) . ')')->get() as $index => $item) {
                    $item->order_column = $index;
                    $item->save();
                }
            }

            if ($request->hasFile('video') && $request->file('video')->isValid()) {
                if ($product->getMedia('video')->count()) {
                    $product->clearMediaCollection('video');
                }

                if (config('app.media_upload') == "s3") {
                    $product->addMediaFromRequest('video')->usingFileName(time() . '.' . $request->video->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('video', 's3');
                } else {
                    $product->addMediaFromRequest('video')->usingFileName(time() . '.' . $request->video->extension())->toMediaCollection('video');
                }
            }

            if ($request->hasFile('banner_image') && $request->file('banner_image')->isValid()) {
                if ($product->getMedia('banner_image')->count()) {
                    $product->clearMediaCollection('banner_image');
                }

                if (config('app.media_upload') == "s3") {
                    $product->addMediaFromRequest('banner_image')->usingFileName(time() . '.' . $request->banner_image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('banner_image', 's3');
                } else {
                    $product->addMediaFromRequest('banner_image')->usingFileName(time() . '.' . $request->banner_image->extension())->toMediaCollection('banner_image');
                }
            }

            return $this->successMessage($this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.');

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(Product $product)
    {
        $data[$this->itm]    = $product;
        $data['tnm']         = strtolower($this->sn);
        $data['rnm']         = $this->rpn;
        $data['sizes']       = Size::orderBy('name', 'asc')->get();
        $data['colors']      = Color::orderBy('name', 'asc')->get();
        $data['materials']   = Material::orderBy('name', 'asc')->get();
        $data['brands']      = Brand::orderBy('name', 'asc')->get();
        $data['collections'] = Collection::whereNull('parent_id')->orderBy('name', 'asc')->get();
        $data['products']    = Product::where('id', '!=', $product->id)->orderBy('name', 'asc')->get();

        $data['serviceCities'] = ServiceCity::orderBy('name', 'asc')->get();

        $data['tags']              = Tag::orderBy('name', 'asc')->get();
        $data['types']             = Type::orderBy('name', 'asc')->get();
        $data['tagIds']            = $product->tags()->pluck('option_id')->toArray();
        $data['collectionIds']     = $product->collections()->pluck('option_id')->toArray();
        $data['typeIds']           = $product->types()->pluck('option_id')->toArray();
        $data['similarProductIds'] = $product->similarProducts()->pluck('option_id')->toArray();
        $data['serviceCityIds']    = $product->serviceCities()->pluck('option_id')->toArray();
        // return $product->projects()->toRawSql();
        // return $data['projectIds'];
        return view('admin.' . $this->rpn . '.edit', $data);
    }
    public function variantCreate($id)
    {
        $product = Product::where('id', $id)->first();

        if (! $product) {
            return redirect()->back();
        }
        $data['id']        = $id;
        $data['product']   = $product;
        $data['tnm']       = strtolower($this->sn) . ' variant';
        $data['rnm']       = $this->rpn;
        $data['sizes']     = Size::orderBy('name', 'asc')->get();
        $data['colors']    = Color::orderBy('name', 'asc')->get();
        $data['materials'] = Material::orderBy('name', 'asc')->get();
        return view('admin.' . $this->rpn . '.variants.create', $data);
    }

    public function variantStore(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
        ]);
        try {
            $product = Product::updateOrCreate(
                ['id' => $request->id],
                [
                    'parent_id'          => $id,
                    'name'               => $request->name,
                    'slug'               => $request->slug,
                    'tag_line'           => $request->tag_line,
                    'description'        => $request->description,
                    'cost'               => $request->cost,
                    'mrp'                => $request->mrp,
                    'price'              => $request->price,
                    'has_stock'          => $request->has_stock,
                    'stock'              => $request->stock,
                    'discount'           => discount($request->mrp, $request->price),
                    'sku'                => $request->sku,
                    'barcode'            => $request->barcode,
                    'size_id'            => $request->size_id,
                    'color_id'           => $request->color_id,
                    'material_id'        => $request->material_id,
                    'has_shipping'       => $request->has_shipping,
                    'has_faqs'           => $request->has_faqs,
                    'has_youtube_videos' => $request->has_youtube_videos,
                    'width'              => $request->width,
                    'height'             => $request->height,
                    'breadth'            => $request->breadth,
                    'weight'             => $request->weight,
                    'user_id'            => auth()->user()->id,
                    'status'             => $request->status,
                ]
            );

            if ($request->hasFile('images')) {
                $fileAdders = $product->addMultipleMediaFromRequest(['images'])->each(function ($fileAdder) {
                    if (config('app.media_upload') == "s3") {
                        $fileAdder->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('images', 's3');
                    } else {
                        $fileAdder->toMediaCollection('images');
                    }
                });
            }

            if ($request->id > 0) {
                ProductFrequentlyAskedQuestion::where('product_id', $product->id)->delete();
                ProductYoutubeVideo::where('product_id', $product->id)->delete();
                if (! empty($request->delete_image_ids)) {
                    $media = Media::whereIn('id', $request->delete_image_ids)->get();
                    if ($media->count()) {
                        foreach ($media as $image) {
                            $model = $image->model_type::find($image->model_id);
                            if (! empty($model)) {
                                $model->deleteMedia($image->id);
                            }
                        }
                    }
                }
            }

            $inputs = [];
            $now    = Carbon::now()->toDateTimeString();

            if (! empty($request->questions)) {
                for ($i = 0; $i < count($request->questions); $i++) {
                    if ($request->questions[$i] && $request->answers[$i]) {
                        $inputs[] = [
                            'product_id' => $product->id,
                            'question'   => $request->questions[$i],
                            'answer'     => $request->answers[$i],
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                }
                if (count($inputs)) {
                    ProductFrequentlyAskedQuestion::insert($inputs);
                    $inputs = [];
                }
            }

            if (! empty($request->youtube_videos)) {
                for ($i = 0; $i < count($request->youtube_videos); $i++) {

                    $youtubeLink = explode("&", str_replace('https://www.youtube.com/watch?v=', 'https://www.youtube.com/embed/', str_replace(
                        'https://youtu.be',
                        'https://www.youtube.com/embed',
                        $request->youtube_videos[$i]
                    )))[0];
                    if (! empty($youtubeLink)) {
                        $inputs[] = [
                            'product_id' => $product->id,
                            'url'        => $youtubeLink,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                }

                if (count($inputs)) {
                    ProductYoutubeVideo::insert($inputs);
                    $inputs = [];
                }
            }

            return $this->successMessage($this->sn . ' variant ' . ($request->id ? 'updated' : 'created') . ' successfully.');

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function variantEdit($id, $variantId)
    {
        $variant = Product::where(['parent_id' => $id, 'id' => $variantId])->first();

        if (! $variant) {
            return redirect()->back();
        }
        $data['id'] = $id;

        $data['variant']   = $variant;
        $data['tnm']       = strtolower($this->sn) . ' variant';
        $data['rnm']       = $this->segment;
        $data['sizes']     = Size::orderBy('name', 'asc')->get();
        $data['colors']    = Color::orderBy('name', 'asc')->get();
        $data['materials'] = Material::orderBy('name', 'asc')->get();

        return view('admin.' . $this->rpn . '.variants.edit', $data);
    }
    public function sorting(Request $request)
    {
        try {
            $products = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if ($products->count()) {
                $data[$this->itms] = $products;
                $data['tnm']       = $this->pn;
                $data['rnm']       = $this->rpn;
                return view('admin.' . $this->rpn . '.sorting', $data);
            } else {
                return redirect()->back();
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function storeSorting(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
        ]);

        try {
            Product::whereNotIn('id', $request->ids)->update(['position' => count($request->ids) + 1]);

            $products = Product::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , " . implode(", ", $request->ids) . ") ASC")->get();

            if ($products->count()) {
                foreach ($products as $key => $product) {
                    $product->update([
                        'id'       => $product->id,
                        'position' => $key + 1,
                    ]);
                }
            }

            return $this->successMessage($this->pn . ' sorting saved successfully.');

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function export(Request $request)
    {
        try {
            $products = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if ($products->count()) {
                return Excel::download(new BrandExport($products), 'Brands-' . time() . '.xlsx');
            } else {
                return redirect()->back();
            }
        } catch (Exception $e) {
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
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function media(Request $request)
    {
        $request->validate([
            'id'    => 'required|numeric',
            'media' => 'required|string',
        ]);

        try {
            $product = Product::find($request->id);
            if ($product) {
                if ($product->getMedia($request->media)->count()) {
                    $product->clearMediaCollection($request->media);
                }
                return $this->successMessage('Sorry! Image deleted successfully.');
            } else {
                return $this->error('Sorry! Something went wrong.');
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function action(Request $request)
    {
        $request->validate([
            'ids'    => 'required|array|min:1',
            'action' => 'required|string|in:Delete,Active,Inactive',
        ]);

        try {
            $products = Product::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($products->get() as $product) {
                        if ($product->getMedia('image')->count()) {
                            $product->clearMediaCollection('image');
                        }
                    }
                    $products->forceDelete();
                    return $this->successMessage($this->pn . ' deleted successfully.');
                    break;
                case 'Active':
                    $products->update(['status' => 'Active']);
                    return $this->successMessage($this->pn . ' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $products->update(['status' => 'Inactive']);
                    return $this->successMessage($this->pn . ' Status changed to Inactive successfully.');
                    break;
                default:
                    return $this->error('Sorry! Something went wrong.');
                    break;
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function getForPackage(Request $request)
    {
        $request->validate([
            'ids'        => 'required|array',
            'package_id' => 'nullable|numeric',
        ]);
        try {
            $conditions['collections'] = $request->ids;
            $conditions['packages']    = [$request->package_id];
            $data['products']          = Product::getPackageQuery($conditions)->get();
            return $this->success($data, 'States listing.');

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function updateStatus(Request $request, Product $product)
    {
        $request->validate([
            'status' => 'required|in:Active,Inactive',
        ]);

        $product->status = $request->status;
        $product->save();

        return response()->json([
            'message' => 'Status updated successfully',
            'status'  => $product->status,
        ]);
    }

}