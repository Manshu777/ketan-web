<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Enquiry;
use App\Models\HeroSlide;
use App\Models\HomepageSection;
use App\Models\Media;
use App\Models\Page;
use App\Models\Service;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;
use App\Policies\ContentPolicy;
use App\Policies\SettingPolicy;
use App\Policies\UserPolicy;
use App\Support\Site;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\DevCommands;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Site::class);
    }

    public function boot(): void
    {
        if ($this->app->environment('local')) {
            DevCommands::register(
                'php -d upload_max_filesize=64M -d post_max_size=70M -d memory_limit=1024M artisan serve',
                'server',
            );
        }

        foreach ([Category::class, Media::class, HeroSlide::class, HomepageSection::class, Service::class, Enquiry::class, Testimonial::class, TeamMember::class, Page::class] as $model) {
            Gate::policy($model, ContentPolicy::class);
        }

        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Setting::class, SettingPolicy::class);

        ResetPassword::createUrlUsing(function (User $user, string $token) {
            return route('admin.password.reset', ['token' => $token, 'email' => $user->email]);
        });

        RateLimiter::for('enquiry', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('login', function (Request $request) {
            $email = (string) $request->input('email');

            return Limit::perMinute(5)->by($request->ip().'|'.strtolower($email));
        });
    }
}
