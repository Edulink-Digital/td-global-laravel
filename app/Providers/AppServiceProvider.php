<?php

namespace App\Providers;

use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Every delete button in the website admin (articles, services, FAQs, slides, menu links, sections, bullets...)
        // asks first, naming the item, so one stray click can't remove something.
        Repeater::configureUsing(fn (Repeater $repeater) => $repeater->deleteAction(
            fn (Action $action) => $action
                ->requiresConfirmation()
                ->modalHeading(function (array $arguments, Repeater $component): string {
                    $label = trim((string) $component->getItemLabel($arguments['item'] ?? ''));

                    return $label !== '' && ! in_array($label, ['Section', 'New article'], true) ? "Delete “{$label}”?" : 'Delete this item?';
                })
                ->modalDescription('It is taken off this page now. The website changes only when you press Save changes, so if you delete the wrong one, reload the page before saving to get it back.')
                ->modalSubmitActionLabel('Yes, delete')
        ));
    }
}
