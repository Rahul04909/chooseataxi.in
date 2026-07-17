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

class WebScraperJob implements ShouldQueue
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
        $client = new Client();

        $client = new Client(HttpClient::create(['timeout' => 60]));

        $link = $crawler->selectLink('Security Advisories')->link();
        $crawler = $client->click($link);

        $crawler->filter('h2 > a')->each(function ($node) {
            print $node->text() . "\n";
        });

        $crawler = $client->request('GET', 'https://github.com/');
        $crawler = $client->click($crawler->selectLink('Sign in')->link());
        $form = $crawler->selectButton('Sign in')->form();
        $crawler = $client->submit($form, ['login' => 'fabpot', 'password' => 'xxxxxx']);
        $crawler->filter('.flash-error')->each(function ($node) {
            print $node->text() . "\n";
        });

    }
}
