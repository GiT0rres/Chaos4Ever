<?php
namespace App\Providers;

use App\Models\Drama;
use App\Policies\DramaPolicy;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Drama::class => DramaPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}