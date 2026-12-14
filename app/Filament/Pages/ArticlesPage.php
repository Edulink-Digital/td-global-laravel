<?php

namespace App\Filament\Pages;

use App\Filament\Support\ContentPage;
use App\Filament\Support\Fields;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\HtmlString;
use App\Support\ArticleBody;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;

class ArticlesPage extends ContentPage
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';

    protected static string|\UnitEnum|null $navigationGroup = 'Services & articles';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Blog articles';

    protected static ?string $title = 'Blog articles';

    protected static ?string $slug = 'articles';

    protected static ?string $previewUrl = '/blog';

    protected static ?string $intro = 'Write and edit the articles on the blog. The newest date is shown first.';

    protected static function files(): array
    {
        return ['articles' => null];
    }

    protected function toForm(array $state): array
    {
        // Articles written before the switch existed are live, so they open as Published.
        // Older articles are stored as sections; the editor opens them as one document.
        $list = array_map(fn ($a) => ['content' => filled($a['content'] ?? null) ? $a['content'] : ArticleBody::fromSections($a['body'] ?? [], '/blog/'.($a['slug'] ?? ''))] + $a + ['published' => true], $state['articles']);

        return ['articles' => ['list' => $list]];
    }

    protected function fromForm(array $state): array
    {
        // The editor's document replaces the old sections.
        return ['articles' => array_values(array_map(fn ($a) => ['body' => []] + $a, $state['articles']['list'] ?? []))];
    }

    protected function fields(): array
    {
        return [
            Repeater::make('articles.list')->label('Articles')->hiddenLabel()->collapsible()->collapsed()->reorderable()
                ->addActionLabel('Write a new article')
                ->itemLabel(fn (array $state) => ($state['title'] ?? 'New article').(($state['published'] ?? false) ? '' : '  ·  DRAFT'))
                ->schema([
                    Section::make('Visibility')->schema([
                        Toggle::make('published')->label('Published')->default(false)->live()
                            ->helperText('On: visitors can read it, and it appears on the blog, the home page, search and the sitemap. Off: it is a draft that only you and other admins can open. New articles start as drafts.'),
                    ]),
                    Section::make('About the article')->columns(2)->schema([
                        Fields::text('title', 'Title', null, true)->columnSpanFull(),
                        Fields::text('slug', 'Web address ending', 'Letters, numbers and dashes. The article lives at /blog/this-ending. Leave it alone on published articles.', true)
                            ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/'),
                        Fields::text('category', 'Category', 'For example Documentation, Compliance or Planning.', true),
                        DatePicker::make('date')->label('Date')->native(false)->displayFormat('j F Y')->format('Y-m-d')->required(),
                        DatePicker::make('updated')->label('Last updated')->native(false)->displayFormat('j F Y')->format('Y-m-d')->helperText('Set this when you change a published article. If empty, the article date is shown.'),
                        Fields::text('author', 'Author', 'A name in [square brackets] is not shown on the site.'),
                        Fields::area('excerpt', 'Short summary', 'Shown on the blog list and in search results.', 2)->required()->columnSpanFull(),
                    ]),
                    Section::make('Featured image')
                        ->description('Shown at the top of the article, on the blog list, on the home page and when the article is shared. Upload your own picture, or pick one from the website\'s photo library.')
                        ->columns(2)->schema([
                            FileUpload::make('cover')->label('Upload a picture')->image()->imagePreviewHeight('220')
                                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(8192)
                                ->imageResizeMode('contain')->imageResizeTargetWidth(2000)->imageResizeTargetHeight(2000)
                                ->disk('public')->directory('uploads')->visibility('public')
                                ->helperText('JPG, PNG or WebP, up to 8 MB. A wide picture works best (about 16:9). It replaces the library photo; remove it to go back.')
                                ->columnSpanFull(),
                            Fields::area('coverAlt', 'Describe the uploaded picture', 'Needed when you upload a picture. Read aloud to people using a screen reader: say what is in it.', 2)
                                ->required(fn (Get $get) => filled($get('cover')))->columnSpanFull(),
                            Fields::photo('image', 'Or use a photo from the library')->required(fn (Get $get) => blank($get('cover')))->live()
                                ->helperText(fn (Get $get) => self::libraryPreview($get('image')))->columnSpanFull(),
                        ]),
                    Section::make('The article')
                        ->description('Write it like a document. Use the toolbar for headings, bold, links, lists, quotes and tables. The picture button adds a photo from your computer, and the + button adds a YouTube or Vimeo video.')
                        ->schema([
                            Fields::rich('content', null, null, '24rem')->required(),
                        ]),
                ]),
        ];
    }

    /** A thumbnail of the chosen library photo under the dropdown, so it is clear what the article shows. */
    private static function libraryPreview(?string $key): HtmlString|string
    {
        if (blank($key) || ! isset(content('images')[$key])) {
            return 'Used when no picture is uploaded.';
        }

        return new HtmlString('<span style="display:block">Used when no picture is uploaded above:</span>'
            .'<img src="'.e(image_src($key)).'" alt="" style="margin-top:.5rem;width:100%;max-width:22rem;aspect-ratio:16/9;object-fit:cover;border-radius:.5rem">');
    }
}
