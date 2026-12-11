<?php

namespace App\Filament\Pages;

use App\Filament\Support\ImageField;
use App\Support\Settings;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class ManageSettings extends Page
{
    protected static ?string $title = 'Website Settings';

    protected static ?string $navigationLabel = 'Website Settings';

    protected static ?string $slug = 'settings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 1;

    /** Pages that have their own search-engine title and description. */
    private const SEO_PAGES = [
        'home' => 'Home page',
        'about' => 'About Us page',
        'timeline' => 'Company Timeline page',
        'contact' => 'Contact page',
    ];

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(Settings::all());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Tabs::make('Settings')
                    ->persistTabInQueryString()
                    ->tabs([
                        Tab::make('General')
                            ->icon(Heroicon::OutlinedHome)
                            ->schema([
                                TextInput::make('site_tagline')
                                    ->label('Tagline')
                                    ->helperText('Shown in the header and footer.')
                                    ->required()
                                    ->maxLength(100),
                            ]),

                        Tab::make('About Us')
                            ->icon(Heroicon::OutlinedBookOpen)
                            ->schema([
                                RichEditor::make('about_content')
                                    ->label('About Us page text')
                                    ->helperText('Company history, values and awards.')
                                    ->toolbarButtons([
                                        ['bold', 'italic', 'underline', 'link'],
                                        ['h2', 'h3'],
                                        ['bulletList', 'orderedList', 'blockquote'],
                                        ['undo', 'redo'],
                                    ]),
                                ImageField::make('about_image', 'settings', 1400)
                                    ->label('About Us photo')
                                    ->helperText('Portrait photos look best. Leave empty to use the default photo.'),
                            ]),

                        Tab::make('Contact')
                            ->icon(Heroicon::OutlinedPhone)
                            ->columns(2)
                            ->schema([
                                TextInput::make('contact_phone')
                                    ->label('Phone number')
                                    ->tel()
                                    ->maxLength(50),
                                TextInput::make('contact_email')
                                    ->label('Public email address')
                                    ->email()
                                    ->maxLength(190),
                                Textarea::make('contact_address')
                                    ->label('Address')
                                    ->rows(3)
                                    ->maxLength(500)
                                    ->columnSpanFull(),
                                Textarea::make('map_embed')
                                    ->label('Google Map')
                                    ->rows(3)
                                    ->columnSpanFull()
                                    ->helperText('In Google Maps, open the place, click Share, then "Embed a map" and copy the HTML. Paste it here. Leave empty to hide the map.'),
                                TextInput::make('notification_email')
                                    ->label('Send new inquiries to')
                                    ->helperText('New contact form messages are emailed here.')
                                    ->email()
                                    ->required()
                                    ->maxLength(190)
                                    ->columnSpanFull(),
                            ]),

                        Tab::make('Social Media')
                            ->icon(Heroicon::OutlinedShare)
                            ->schema([
                                TextInput::make('facebook_url')
                                    ->label('Facebook page link')
                                    ->url()
                                    ->maxLength(255)
                                    ->placeholder('https://www.facebook.com/...'),
                                TextInput::make('instagram_url')
                                    ->label('Instagram link')
                                    ->url()
                                    ->maxLength(255)
                                    ->placeholder('https://www.instagram.com/...'),
                            ]),

                        Tab::make('Chat Box')
                            ->icon(Heroicon::OutlinedChatBubbleLeftEllipsis)
                            ->schema([
                                Textarea::make('chat_greeting')
                                    ->label('Greeting message')
                                    ->helperText('The first message visitors see when they open the chat box. Manage the questions under "Chat FAQs".')
                                    ->required()
                                    ->rows(3)
                                    ->maxLength(300),
                            ]),

                        Tab::make('Search Engines (SEO)')
                            ->icon(Heroicon::OutlinedMagnifyingGlass)
                            ->schema(collect(self::SEO_PAGES)->map(fn (string $label, string $page) => Section::make($label)
                                ->compact()
                                ->schema([
                                    TextInput::make("seo.$page.title")
                                        ->label('Title')
                                        ->helperText('Shown as the link in Google results. Aim for under 60 characters.')
                                        ->maxLength(70),
                                    Textarea::make("seo.$page.description")
                                        ->label('Description')
                                        ->helperText('Shown under the link in Google results. Aim for 120 to 160 characters.')
                                        ->rows(2)
                                        ->maxLength(200),
                                ]))->values()->all()),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')
                            ->label('Save changes')
                            ->submit('save')
                            ->keyBindings(['mod+s']),
                    ])->sticky(),
                ]),
        ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $oldImage = Settings::get('about_image');

        $data['about_content'] = Str::sanitizeHtml((string) ($data['about_content'] ?? ''));

        Settings::put($data);

        if ($oldImage && $oldImage !== ($data['about_image'] ?? null)) {
            Storage::disk('public')->delete($oldImage);
        }

        Notification::make()
            ->title('Settings saved')
            ->success()
            ->send();
    }
}
