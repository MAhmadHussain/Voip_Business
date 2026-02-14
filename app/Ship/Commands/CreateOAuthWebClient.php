<?php

namespace App\Ship\Commands;

use Apiato\Core\Console\Command as ParentCommand;
use Laravel\Passport\Client;

final class CreateOAuthWebClient extends ParentCommand
{
    protected $signature = 'passport:client-web
                            {--force : Create a new client even if one is configured}';
    protected $description = 'Create the OAuth password grant client for API login and print credentials for .env';

    public function handle(): int
    {
        $id = config('appSection-authentication.clients.web.id');
        $secret = config('appSection-authentication.clients.web.secret');

        if (!$this->option('force') && $id && $secret && Client::find($id)) {
            $this->info('Web client already configured. CLIENT_WEB_ID and CLIENT_WEB_SECRET are set.');
            return self::SUCCESS;
        }

        $provider = array_key_exists('users', config('auth.providers')) ? 'users' : null;
        $client = Client::factory()
            ->asPasswordClient()
            ->createOne([
                'name' => 'VoIP Web Client',
                'provider' => $provider,
            ]);

        $this->newLine();
        $this->info('Add these to your .env file:');
        $this->line('CLIENT_WEB_ID=' . $client->id);
        $this->line('CLIENT_WEB_SECRET=' . $client->plainSecret);
        $this->newLine();
        $this->warn('Then run: php artisan config:clear');
        $this->newLine();

        return self::SUCCESS;
    }
}
