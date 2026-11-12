<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;

class ManageSettings extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Website Settings';

    protected static ?string $navigationGroup = 'Website Management';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Website Settings';

    protected static string $view = 'filament.pages.manage-settings';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return Auth::user()?->hasRole('Admin') ?? false;
    }

    public function mount(): void
    {
        $settings = Setting::query()->first();

        if (! $settings) {
            $settings = Setting::create([
                'restaurant_name' => 'Your Restaurant',
            ]);
        }

        $this->form->fill($settings->attributesToArray());
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([

                // Homepage Hero
                Section::make('Homepage Hero')
                    ->description('Manage the main homepage banner.')
                    ->schema([
                        TextInput::make('hero_subtitle')
                            ->label('Hero Subtitle')
                            ->maxLength(255),

                        TextInput::make('hero_heading')
                            ->label('Hero Heading')
                            ->maxLength(255),

                        Textarea::make('hero_description')
                            ->label('Hero Description')
                            ->rows(3)
                            ->columnSpanFull(),

                        FileUpload::make('hero_image')
                            ->label('Hero Background Image')
                            ->image()
                            ->disk('public')
                            ->directory('homepage')
                            ->visibility('public')
                            ->imageEditor()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                // Welcome Section
                Section::make('Welcome Section')
                    ->description('Manage homepage welcome content and photography.')
                    ->schema([
                        TextInput::make('welcome_heading')
                            ->label('Heading')
                            ->maxLength(255),

                        Textarea::make('welcome_description')
                            ->label('Description')
                            ->rows(4)
                            ->columnSpanFull(),

                        FileUpload::make('welcome_image')
                            ->label('Main Image')
                            ->image()
                            ->disk('public')
                            ->directory('homepage')
                            ->visibility('public'),

                        FileUpload::make('welcome_image_2')
                            ->label('Second Image')
                            ->image()
                            ->disk('public')
                            ->directory('homepage')
                            ->visibility('public'),

                        FileUpload::make('welcome_image_3')
                            ->label('Third Image')
                            ->image()
                            ->disk('public')
                            ->directory('homepage')
                            ->visibility('public'),
                    ])
                    ->columns(3),

                // Our Story Section
                Section::make('Our Story Section')
                    ->description('Manage restaurant story content.')
                    ->schema([
                        TextInput::make('story_heading')
                            ->label('Heading')
                            ->maxLength(255),

                        Textarea::make('story_description')
                            ->label('Description')
                            ->rows(4)
                            ->columnSpanFull(),

                        FileUpload::make('story_image')
                            ->label('Story Image')
                            ->image()
                            ->disk('public')
                            ->directory('homepage')
                            ->visibility('public')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                // Reservation CTA
                Section::make('Reservation Call To Action')
                    ->description('Manage the homepage reservation banner.')
                    ->schema([
                        TextInput::make('reservation_heading')
                            ->label('Heading')
                            ->maxLength(255),

                        Textarea::make('reservation_description')
                            ->label('Description')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                    // Our Specialities
                Section::make('Our Specialities')
                    ->description('Manage the homepage specialities section.')
                    ->schema([
                        TextInput::make('specialities_heading')
                            ->label('Section Heading')
                            ->maxLength(255),

                        Textarea::make('specialities_description')
                            ->label('Section Description')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                // Popular Dishes
                Section::make('Popular Dishes')
                    ->description('Manage the popular dishes section heading. Manage individual dishes through Menu Management.')
                    ->schema([
                        TextInput::make('popular_dishes_heading')
                            ->label('Section Heading')
                            ->maxLength(255),

                        Textarea::make('popular_dishes_description')
                            ->label('Section Description')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                // Visit Us
                Section::make('Visit Us')
                    ->description('Manage the homepage Visit Us section.')
                    ->schema([
                        TextInput::make('visit_us_heading')
                            ->label('Section Heading')
                            ->maxLength(255),

                        Textarea::make('visit_us_description')
                            ->label('Section Description')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                // Restaurant Information
                Section::make('Restaurant Information')
                    ->description('Manage your restaurant identity and basic information.')
                    ->schema([
                        TextInput::make('restaurant_name')
                            ->label('Restaurant Name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('tagline')
                            ->label('Restaurant Tagline')
                            ->maxLength(255),

                        FileUpload::make('logo')
                            ->label('Restaurant Logo')
                            ->image()
                            ->disk('public')
                            ->directory('restaurant')
                            ->visibility('public')
                            ->imageEditor()
                            ->maxSize(2048),
                    ])
                    ->columns(2),

                // Contact Information
                Section::make('Contact Information')
                    ->schema([
                        TextInput::make('email')
                            ->email()
                            ->maxLength(255),

                        TextInput::make('phone')
                            ->tel()
                            ->maxLength(255),

                        TextInput::make('address')
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                // Social Media
                Section::make('Social Media')
                    ->schema([
                        TextInput::make('facebook_url')
                            ->label('Facebook URL')
                            ->url()
                            ->maxLength(255),

                        TextInput::make('instagram_url')
                            ->label('Instagram URL')
                            ->url()
                            ->maxLength(255),

                        TextInput::make('website_url')
                            ->label('Website URL')
                            ->url()
                            ->maxLength(255),
                    ])
                    ->columns(2),

                // Business Information
                Section::make('Business Information')
                    ->schema([
                        TextInput::make('company_registration_number')
                            ->label('Company Registration Number')
                            ->maxLength(255),

                        TextInput::make('currency')
                            ->required()
                            ->default('DKK')
                            ->maxLength(10),

                        TextInput::make('timezone')
                            ->required()
                            ->default('Europe/Copenhagen')
                            ->maxLength(255),
                    ])
                    ->columns(2),
                    // SEO Settings
                    Section::make('SEO Settings')
                        ->description('Manage default search engine and social sharing metadata.')
                        ->schema([
                            TextInput::make('seo_title')
                                ->label('SEO Title')
                                ->maxLength(255)
                                ->helperText('Recommended: 50–60 characters.'),

                            Textarea::make('seo_description')
                                ->label('Meta Description')
                                ->rows(3)
                                ->maxLength(160)
                                ->columnSpanFull()
                                ->helperText('Recommended: 150–160 characters.'),

                            FileUpload::make('og_image')
                                ->label('Open Graph Image')
                                ->image()
                                ->disk('public')
                                ->directory('seo')
                                ->visibility('public')
                                ->imageEditor()
                                ->maxSize(2048)
                                ->columnSpanFull(),
                        ])
                        ->columns(2),

            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $settings = Setting::query()->first();

        if (! $settings) {
            $settings = Setting::create([
                'restaurant_name' => 'Your Restaurant',
            ]);
        }

        $settings->update($data);

        Notification::make()
            ->title('Website settings saved successfully!')
            ->success()
            ->send();
    }
}
