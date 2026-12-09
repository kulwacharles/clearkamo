<?php

namespace App\Providers;

use App\Livewire\Frontend\WhoWeAreComponent;
use App\Models\About;
use App\Models\Blog;
use App\Models\Client;
use App\Models\CoreValue;
use App\Models\FocusArea;
use App\Models\GalleryPhoto;
use App\Models\HomeItem;
use App\Models\Project;
use App\Models\Publication;
use App\Models\Service;
use App\Models\Slider;
use App\Models\Team;
use App\Models\Testimony;
use App\Models\Vacancy;
use App\Models\WhoWeAre;
use App\Support\LivewireComponentRegistry;
use App\Support\Photo;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (! class_exists(\Livewire\Mechanisms\ComponentRegistry::class)) {
            class_alias(
                LivewireComponentRegistry::class,
                \Livewire\Mechanisms\ComponentRegistry::class
            );
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        View::addNamespace('layouts', resource_path('views/components/layouts'));
        // @txt('key') prints escaped text from the admin menu screens.
        Blade::directive('txt', fn (string $arguments) => "<?php echo e(\\App\\Models\\SiteContent::text({$arguments})); ?>");
        Livewire::component('frontend.who-we-are', WhoWeAreComponent::class);
        // Check the user's role again on every Livewire action, not only when the page opens.
        Livewire::addPersistentMiddleware([\App\Http\Middleware\AdminAccess::class]);

        // Create web-sized copies whenever an admin saves something with a photo.
        foreach ([HomeItem::class, Team::class, FocusArea::class, Project::class, Service::class, Vacancy::class, CoreValue::class, Slider::class, WhoWeAre::class, Publication::class, Client::class, Testimony::class, Blog::class, GalleryPhoto::class, About::class] as $model) {
            $model::saved(function ($record) {
                app()->terminating(function () use ($record) {
                    foreach (['image', 'image_path', 'secondary_image_path', 'market_position_image_path', 'purpose_image_path', 'logo'] as $column) {
                        Photo::resize($record->getAttribute($column));
                    }
                });
            });
        }
    }
}
