<?php

namespace App\Filament\Pages;

use App\Filament\Support\ContentPage;
use App\Filament\Support\Fields;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;

class ButtonsAndForms extends ContentPage
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cursor-arrow-rays';

    protected static string|\UnitEnum|null $navigationGroup = 'Pages';

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationLabel = 'Buttons & forms';

    protected static ?string $title = 'Buttons, form labels & messages';

    protected static ?string $slug = 'buttons-and-forms';

    protected static ?string $previewUrl = '/quote';

    protected static ?string $intro = 'The text on buttons and links, the labels on the contact, quote and calculator forms, and the messages visitors see after sending.';

    protected static function files(): array
    {
        return ['labels' => null];
    }

    /** @param  array<string, string>  $map  field => label */
    private function group(string $group, array $map, array $long = [], array $help = []): array
    {
        $fields = [];
        foreach ($map as $key => $label) {
            $path = "labels.$group.$key";
            $fields[] = in_array($key, $long, true)
                ? Fields::area($path, $label, $help[$key] ?? null, 2)->columnSpanFull()
                : Fields::text($path, $label, $help[$key] ?? null);
        }

        return $fields;
    }

    protected function fields(): array
    {
        return [
            Tabs::make('Labels')->persistTabInQueryString()->tabs([
                Tab::make('Buttons & links')->icon('heroicon-o-cursor-arrow-rays')->schema([
                    Section::make('Buttons and links used across the website')->columns(2)->schema($this->group('buttons', [
                        'requestQuote' => 'Request a quote (main button)',
                        'getQuote' => 'Get a quote (service pages)',
                        'exactQuote' => 'Get an exact quote (calculator)',
                        'contactUs' => 'Contact us',
                        'call' => 'Call button',
                        'learnMore' => 'Learn more (service cards)',
                        'readMore' => 'Read more (article cards)',
                        'allArticles' => 'All articles',
                        'moreAboutUs' => 'More about us',
                        'agentLink' => 'Link to the Gelephu Mindfulness City clearing-agent page',
                        'estimateCost' => 'Estimate the cost',
                        'calculateCost' => 'Calculate cost (home page)',
                        'whatsapp' => 'WhatsApp link',
                        'directions' => 'Get directions',
                        'backToTop' => 'Back to top',
                        'staffLogin' => 'Staff login link (top bar)',
                    ], [], ['call' => 'Use {phone} for the phone number.'])),
                ]),
                Tab::make('Contact form')->icon('heroicon-o-envelope')->schema([
                    Section::make('Contact form')->description('The grey example text inside each box is the "example".')->columns(2)->schema($this->group('contactForm', [
                        'nameLabel' => 'Name: label', 'namePlaceholder' => 'Name: example',
                        'emailLabel' => 'Email: label', 'emailPlaceholder' => 'Email: example',
                        'messageLabel' => 'Message: label', 'messageHint' => 'Message: help text', 'messagePlaceholder' => 'Message: example',
                        'submit' => 'Send button',
                    ], ['messagePlaceholder'])),
                ]),
                Tab::make('Quote form')->icon('heroicon-o-document-check')->schema([
                    Section::make('Your details')->columns(2)->schema($this->group('quoteForm', [
                        'detailsLegend' => 'Group title', 'planLabel' => 'Label before the chosen plan',
                        'nameLabel' => 'Name: label', 'namePlaceholder' => 'Name: example',
                        'emailLabel' => 'Email: label', 'emailPlaceholder' => 'Email: example',
                        'companyLabel' => 'Company: label', 'companyPlaceholder' => 'Company: example',
                    ])),
                    Section::make('Your shipment')->columns(2)->schema($this->group('quoteForm', [
                        'shipmentLegend' => 'Group title', 'directionLabel' => 'Import or export: label',
                        'importOption' => 'Import option', 'exportOption' => 'Export option',
                        'modeLabel' => 'Shipping method: label', 'airOption' => 'Air option', 'roadOption' => 'Road option', 'railOption' => 'Rail option',
                        'goodsLabel' => 'Goods: label', 'goodsHint' => 'Goods: help text', 'detailsLabel' => 'Extra details: label',
                        'submit' => 'Send button',
                    ])),
                ]),
                Tab::make('Calculator')->icon('heroicon-o-calculator')->schema([
                    Section::make('Cost calculator')->columns(2)->schema($this->group('calculatorForm', [
                        'title' => 'Heading', 'intro' => 'Text under the heading',
                        'sizeLegend' => 'Container size: title',
                        'weightLabel' => 'Weight: label', 'weightHint' => 'Weight: help text', 'weightError' => 'Weight: error message',
                        'nightsLabel' => 'Detention nights: label', 'nightsHint' => 'Detention nights: help text', 'nightsError' => 'Detention nights: error message',
                        'packagePrice' => 'Breakdown: package price', 'detention' => 'Breakdown: detention',
                        'estimateTitle' => 'Result box: title', 'estimateCaption' => 'Result box: caption',
                        'overResult' => 'Result box: weight above the rates', 'badResult' => 'Result box: when the numbers are not valid',
                        'disclaimer' => 'Result box: small print', 'includedLink' => 'Result box: link to what is included',
                    ], ['nightsHint', 'disclaimer'], ['nightsHint' => 'Use {rate} for the detention charge per night.'])),
                ]),
                Tab::make('Transport estimate')->icon('heroicon-o-truck')->schema([
                    Section::make('Transport and small bags estimate')->columns(2)->schema($this->group('transportForm', [
                        'title' => 'Heading', 'intro' => 'Text under the heading', 'loadLegend' => 'Load type: title',
                        'fromLabel' => 'From: label', 'toLabel' => 'To: label', 'bhutanGroup' => 'List group: Bhutan', 'indiaGroup' => 'List group: India',
                        'choose' => 'List: before a choice', 'weightLabel' => 'Weight: label', 'weightError' => 'Weight: error message',
                        'estimateTitle' => 'Result box: title', 'prompt' => 'Result box: before a choice', 'contactResult' => 'Result box: no figure for this trip',
                        'distance' => 'Result box: distance', 'border' => 'Result box: border note', 'disclaimer' => 'Result box: small print', 'button' => 'Result box: button',
                    ])),
                ]),
                Tab::make('Hidden text')->icon('heroicon-o-eye-slash')->schema([
                    Section::make('Read aloud by screen readers, or shown as a hint')->description('Visitors who use a screen reader hear these. The search box example text is shown on screen.')->columns(2)->schema($this->group('a11y', [
                        'skip' => 'Skip link at the very top',
                        'backToTop' => 'Back to top button (bottom left)',
                        'newTab' => 'Added to links that open a new tab',
                        'mapNewTab' => 'Map directions link: new tab note',
                        'searchLabel' => 'Search box: label', 'searchPlaceholder' => 'Search box: example text', 'searchButton' => 'Search button',
                        'menu' => 'Phone menu button', 'close' => 'Close button', 'emailUs' => 'Email button (bottom right)', 'viewFullSize' => 'Certificate: view full size',
                        'prevSlide' => 'Banner: previous', 'nextSlide' => 'Banner: next', 'stopSlides' => 'Banner: stop the slide show', 'startSlides' => 'Banner: start the slide show',
                    ])),
                ]),
                Tab::make('Messages')->icon('heroicon-o-chat-bubble-bottom-center-text')->schema([
                    Section::make('After sending')->description('Use {name} and {email} to include what the visitor typed.')->columns(1)->schema($this->group('messages', [
                        'contactSuccess' => 'Contact form: sent',
                        'quoteSuccess' => 'Quote form: sent',
                        'notConnected' => 'When the form is not connected',
                        'sendFailed' => 'When sending fails',
                        'tooMany' => 'When someone sends too many messages',
                    ], ['contactSuccess', 'quoteSuccess', 'notConnected', 'sendFailed', 'tooMany'], ['notConnected' => 'Use {email} for the company email.'])),
                    Section::make('Problems with what was typed')->columns(2)->schema($this->group('messages', [
                        'enterName' => 'Name missing', 'enterEmail' => 'Email missing', 'badEmail' => 'Email not valid',
                        'enterMessage' => 'Message missing', 'chooseDirection' => 'Import or export not chosen',
                        'chooseMode' => 'Shipping method not chosen', 'enterGoods' => 'Goods not described',
                    ])),
                    Section::make('Small words')->columns(2)->schema($this->group('common', [
                        'optional' => 'Tag after optional fields', 'choose' => 'First choice in drop-downs', 'lastUpdated' => 'Blog article: before the update date',
                    ])),
                ]),
            ]),
        ];
    }
}
