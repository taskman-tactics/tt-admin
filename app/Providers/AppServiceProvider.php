<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Dedoc\Scramble\Scramble;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\DevCommands;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Spatie\Health\Checks\Checks\DatabaseCheck;
use Spatie\Health\Checks\Checks\DebugModeCheck;
use Spatie\Health\Checks\Checks\EnvironmentCheck;
use Spatie\Health\Checks\Checks\OptimizedAppCheck;
use Spatie\Health\Checks\Checks\PingCheck;
use Spatie\Health\Checks\Checks\ScheduleCheck;
use Spatie\Health\Facades\Health;

class AppServiceProvider extends ServiceProvider {
    /**
     * Register any application services.
     */
    public function register(): void {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void {
        Health::checks([
            DebugModeCheck::new(),
            EnvironmentCheck::new(),
            OptimizedAppCheck::new(),
            DatabaseCheck::new(),
            ScheduleCheck::new(),
            PingCheck::new()->url(config('app.url')),
        ]);

        Table::configureUsing(function (Table $table) {
            $table->poll();
        });

        DevCommands::artisan('schedule:work', 'scheduler')->orange();

        $this->configureDefaults();
        $this->configureApiDocumentation();
    }

    /**
     * Configure Scramble OpenAPI docs for the public JSON:API (dev dependency).
     */
    protected function configureApiDocumentation(): void {
        if (! class_exists(Scramble::class)) {
            return;
        }

        Gate::define('viewApiDocs', fn (?object $user = null): bool => ! app()->isProduction());

        Scramble::configure()
            ->jsonApi(maxRelationshipDepth: 2);
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void {
        Model::unguard();

        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
