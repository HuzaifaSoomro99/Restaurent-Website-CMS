<?php

namespace App\Filament\Pages;

use App\Models\OpeningHour;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;

class ManageOpeningHours extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationGroup = 'Restaurant Management';

    protected static ?string $navigationLabel = 'Opening Hours';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.manage-opening-hours';

    public ?array $data = [];

    public function mount(): void
    {
        $weeklyHours = OpeningHour::where('is_special', false)
            ->get()
            ->keyBy('day_of_week');

        $days = [
            'Monday',
            'Tuesday',
            'Wednesday',
            'Thursday',
            'Friday',
            'Saturday',
            'Sunday',
        ];

        $weekly = [];

        foreach ($days as $day) {
            $hour = $weeklyHours->get($day);

            $weekly[] = [
                'day_of_week' => $day,
                'opening_time' => $hour?->opening_time,
                'closing_time' => $hour?->closing_time,
                'is_closed' => $hour?->is_closed ?? false,
            ];
        }

        $specialHours = OpeningHour::where('is_special', true)
            ->orderBy('special_date')
            ->get()
            ->map(fn ($hour) => [
                'special_date' => $hour->special_date?->format('Y-m-d'),
                'label' => $hour->label,
                'opening_time' => $hour->opening_time,
                'closing_time' => $hour->closing_time,
                'is_closed' => $hour->is_closed,
            ])
            ->toArray();

        $this->form->fill([
            'weekly_hours' => $weekly,
            'special_hours' => $specialHours,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Section::make('Weekly Opening Hours')
                    ->description('Manage your regular restaurant opening schedule.')
                    ->schema([

                        Forms\Components\Repeater::make('weekly_hours')
                            ->label('Weekly Schedule')
                            ->schema([

                                Forms\Components\Select::make('day_of_week')
                                    ->options([
                                        'Monday' => 'Monday',
                                        'Tuesday' => 'Tuesday',
                                        'Wednesday' => 'Wednesday',
                                        'Thursday' => 'Thursday',
                                        'Friday' => 'Friday',
                                        'Saturday' => 'Saturday',
                                        'Sunday' => 'Sunday',
                                    ])
                                    ->required()
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems(),

                                Forms\Components\TimePicker::make('opening_time')
                                    ->seconds(false)
                                    ->required(fn (Forms\Get $get) => ! $get('is_closed'))
                                    ->visible(fn (Forms\Get $get) => ! $get('is_closed')),

                                Forms\Components\TimePicker::make('closing_time')
                                    ->seconds(false)
                                    ->required(fn (Forms\Get $get) => ! $get('is_closed'))
                                    ->visible(fn (Forms\Get $get) => ! $get('is_closed')),

                                Forms\Components\Toggle::make('is_closed')
                                    ->label('Closed')
                                    ->default(false)
                                    ->live(),

                            ])
                            ->columns(4)
                            ->defaultItems(7)
                            ->minItems(7)
                            ->maxItems(7)
                            ->addable(false)
                            ->deletable(false)
                            ->reorderable(false),

                    ]),

                Forms\Components\Section::make('Special & Holiday Hours')
                    ->description('Add special opening hours for holidays, events and temporary closures.')
                    ->schema([

                        Forms\Components\Repeater::make('special_hours')
                            ->label('Special Dates')
                            ->schema([

                                Forms\Components\DatePicker::make('special_date')
                                    ->required(),

                                Forms\Components\TextInput::make('label')
                                    ->label('Holiday / Event Name')
                                    ->placeholder('Christmas, New Year')
                                    ->required()
                                    ->maxLength(255),

                                Forms\Components\Toggle::make('is_closed')
                                    ->label('Closed')
                                    ->default(false)
                                    ->live(),

                                Forms\Components\TimePicker::make('opening_time')
                                    ->seconds(false)
                                    ->required(fn (Forms\Get $get) => ! $get('is_closed'))
                                    ->visible(fn (Forms\Get $get) => ! $get('is_closed')),

                                Forms\Components\TimePicker::make('closing_time')
                                    ->seconds(false)
                                    ->required(fn (Forms\Get $get) => ! $get('is_closed'))
                                    ->visible(fn (Forms\Get $get) => ! $get('is_closed')),

                            ])
                            ->columns(2)
                            ->addActionLabel('Add Special Day')
                            ->reorderable(false),

                    ]),

            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        DB::transaction(function () use ($data) {

            foreach ($data['weekly_hours'] as $hour) {

                OpeningHour::updateOrCreate(
                    [
                        'day_of_week' => $hour['day_of_week'],
                        'is_special' => false,
                    ],
                    [
                        'opening_time' => $hour['is_closed']
                            ? null : $hour['opening_time'],

                        'closing_time' => $hour['is_closed']
                            ? null : $hour['closing_time'],

                        'is_closed' => $hour['is_closed'] ?? false,
                        'special_date' => null,
                        'label' => null,
                    ]
                );
            }

            OpeningHour::where('is_special', true)->delete();

            foreach ($data['special_hours'] ?? [] as $hour) {

                OpeningHour::create([
                    'day_of_week' => null,
                    'special_date' => $hour['special_date'],
                    'label' => $hour['label'],

                    'opening_time' => $hour['is_closed']
                        ? null : $hour['opening_time'],

                    'closing_time' => $hour['is_closed']
                        ? null : $hour['closing_time'],

                    'is_closed' => $hour['is_closed'] ?? false,
                    'is_special' => true,
                ]);
            }

        });

        Notification::make()
            ->title('Opening hours updated successfully!')
            ->success()
            ->send();
    }
}
