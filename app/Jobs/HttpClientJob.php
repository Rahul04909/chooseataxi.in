<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;
use GuzzleHttp\Psr7;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductOption;
use App\Models\ProductOptionValue;
use App\Models\ProductOptionValueVariant;

class GetItemMasterJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public $baseURL;
    public $username;
    public $password;
    public $authorization;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->baseURL = env('LE_BASE_URL', '');
        $this->username = env('LE_USERNAME', '');
        $this->password = env('LE_PASSWORD', '');
        $this->authorization = env('LE_Authorization', '');
    }


    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        ini_set('max_execution_time', 18000);
        ini_set('memory_limit', '2048M');
        try {
            $objCarbon = new Carbon();

            $year = $objCarbon->now()->year;

            $client = new \GuzzleHttp\Client();

            $response = $client->request('POST', $this->baseURL.'/GetItemMaster', [
                'headers'  => [
                    'Username' => $this->username,
                    'Password' => $this->password,
                    'Authorization' => $this->authorization
                ],
                'form_params' => [
                    "GlobalModifyCode" => 0,
                    "Doc_Codes" => "",
                    "DateFrom" => $year."-01-01",
                    "DateTo" => $year."-12-31"
                ]
            ]);

            if ($response->getStatusCode() == 200) {
                $response = json_decode($response->getBody());

                if($response->Status) {
                    $items = $response->GetData;
                    if(!empty($items)) {

                        $objProduct = new Product();
                        $objProductVariant = new ProductVariant();
                        $objProductOption = new ProductOption();
                        $objProductOptionValue = new ProductOptionValue();
                        $objProductOptionValueVariant = new ProductOptionValueVariant();

                        $now = $objCarbon->now()->toDateTimeString();

                        $addProductOptionValueVariant = $editProductOptionValueVariant = [];

                        foreach ($items as $item) {

                            $product = $objProduct->where('article_no', $item->ItemNameWOShade)->first();

                            if(empty($product)) {
                                $product = $objProduct->create([
                                    'article_no' => $item->ItemNameWOShade,
                                    'season_year' => $year,
                                    'name' => $item->ItemNameWOShade,
                                    'tag_line' => $item->Shade_Name,
                                    'status' => 'Inactive',
                                    'url' => Str::slug($item->ItemNameWOShade),
                                    'options' => 1
                                ]);
                            }

                            $productVariant = $objProductVariant->where(['barcode' => $item->UserCode])->first();

                            $inputs = [
                                'name' => $item->ItemNameWithShade,
                                'url' => Str::slug($item->ItemNameWithShade),
                                'price' => $item->SaleRate,
                                'compare_at_price' => $item->MRP,
                                'sku' => $item->HSN_Code,
                                'barcode' => $item->UserCode,
                                'status' => $product->status,
                                'product_id' => $product->id,
                            ];

                            if (!empty($productVariant)) {
                                unset($inputs['status']);
                                $productVariant->fill($inputs)->save();
                            } else {
                                $productVariant = $objProductVariant->create($inputs);
                            }

                            $inputs = [
                                'product_id' => $product->id,
                                'name' => 'Size'
                            ];

                            $productOption = $objProductOption->where($inputs)->first();

                            if(empty($productOption)) {
                                $productOption = $objProductOption->create($inputs);
                            }

                            if(!empty($item->PackName)) {

                                $inputs = [
                                    'product_option_id' => $productOption->id,
                                    'name' => $item->PackName
                                ];

                                $productOptionValue = $objProductOptionValue->where($inputs)->first();

                                if(empty($productOptionValue)) {
                                    $productOptionValue = $objProductOptionValue->create($inputs);
                                }

                                $inputs = [
                                    'product_option_value_id' => $productOptionValue->id,
                                    'product_variant_id' => $productVariant->id
                                ];

                                $productOptionValueVariant = $objProductOptionValueVariant->where($inputs)->first();

                                if(empty($productOptionValueVariant)) {
                                    $objProductOptionValueVariant->create($inputs);
                                }

                            }

                            $inputs = [
                                'product_id' => $product->id,
                                'name' => 'Color'
                            ];

                            $productOption = $objProductOption->where($inputs)->first();

                            if (empty($productOption)) {
                                $productOption = $objProductOption->create($inputs);
                            }


                            if(!empty($item->Shade_Name)) {
                                $inputs = [
                                    'product_option_id' => $productOption->id,
                                    'name' => $item->Shade_Name
                                ];

                                $productOptionValue = $objProductOptionValue->where($inputs)->first();

                                if(empty($productOptionValue)) {
                                    $productOptionValue = $objProductOptionValue->create($inputs);
                                }

                                $inputs = [
                                    'product_option_value_id' => $productOptionValue->id,
                                    'product_variant_id' => $productVariant->id
                                ];

                                $productOptionValueVariant = $objProductOptionValueVariant->where($inputs)->first();

                                if(empty($productOptionValueVariant)) {
                                    $objProductOptionValueVariant->create($inputs);
                                }
                            }
                        }
                    }
                } else {
                    echo $response->Message;
                }
            }
        } catch (ClientException $e) {
            echo Psr7\Message::toString($e->getResponse());
        }
    }
}