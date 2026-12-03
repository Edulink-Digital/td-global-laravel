<?php

namespace App\Filament\Pages;

use App\Filament\Support\ContentPage;
use App\Filament\Support\Fields;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;

class PricingPage extends ContentPage
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';

    protected static string|\UnitEnum|null $navigationGroup = 'Pages';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Pricing & calculator';

    protected static ?string $title = 'Container rates & cost calculator';

    protected static ?string $slug = 'pricing';

    protected static ?string $previewUrl = '/pricing';

    protected static ?string $intro = 'The container rates on the Home and Pricing pages. The cost calculator uses the same numbers.';

    protected static function files(): array
    {
        return ['containers' => null];
    }

    protected function fields(): array
    {
        $lines = fn (string $name, string $label) => Repeater::make('containers.'.$name)->label($label)->simple(TextInput::make('text')->required()->maxLength(400))->addActionLabel('Add a line')->reorderable();

        return [
            Section::make('Container rates')->schema([
                Repeater::make('containers.sizes')->hiddenLabel()->collapsible()->addActionLabel('Add a container size')
                    ->itemLabel(fn (array $state) => $state['name'] ?? 'Container')
                    ->columns(2)->schema([
                        Fields::text('key', 'Short code', 'Such as 20 or 40. Each size needs its own.', true),
                        Fields::text('name', 'Name shown', null, true),
                        Repeater::make('bands')->label('Weight bands, lightest first')->columns(3)->reorderable()->addActionLabel('Add a band')->columnSpanFull()->schema([
                            Fields::text('label', 'Weight as shown', 'Like 0 – 17 MT.', true),
                            TextInput::make('upTo')->label('Up to (tonnes)')->numeric()->minValue(0)->required(),
                            TextInput::make('price')->label('Price')->numeric()->minValue(0)->required()->prefix('Nu.'),
                        ]),
                    ]),
                TextInput::make('containers.detentionPerNight')->label('Vehicle detention per night')->numeric()->minValue(0)->required()->prefix('Nu.'),
            ]),
            Section::make('Package details')->collapsible()->schema([
                $lines('included', 'Included'),
                $lines('excluded', 'Not included'),
                $lines('terms', 'Terms and conditions'),
                $lines('documents', 'Documents needed'),
            ]),
        ];
    }
}
