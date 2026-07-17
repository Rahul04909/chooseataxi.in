<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Goutte\Client;
use Symfony\Component\HttpClient\HttpClient;
use DB;

class DataImportJob implements ShouldQueue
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
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $items = [];
        foreach (DB::connection('mysql2')->table('wp_posts')->orderBy('id', 'asc')->limit(1000)->get() as $blog) {
            $items[] = [
                 'name' => $blog->post_title,
                 'slug' => Str::slug($blog->post_title),
                 'description' => strip_tags($blog->post_content),
                 'position' => 0,
                 'status' => 'Inactive',
                 'meta_title' => $blog->post_title,
                 'meta_keywords' => $blog->post_title,
                 'meta_description' => $blog->post_title,
                 'created_at' => $blog->post_date,
                 'updated_at' => $blog->post_date,
                 'user_id' => auth()->user()->id,
            ];
        }
        Blog::insert($items);
    }
}
