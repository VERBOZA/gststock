<?php

namespace App\Providers;

use App\Models\Idea;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate as Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            return config('app.frontend_url')."/password-reset/$token?email={$notifiable->getEmailForPasswordReset()}";
        });
        //Role
        Gate::define('admin',function(User $user):bool{
            return (bool) $user->is_admin;
        });

        //Permission
        Gate::define('idea.delete',function(User $user,Idea $idea):bool{
            return ((bool) $user->is_admin||$user->id===$idea->user_id);
        });

        Gate::define('idea.edit',function(User $user,Idea $idea):bool{
            return ((bool) $user->is_admin||$user->id===$idea->user_id);
        });
    }
}
