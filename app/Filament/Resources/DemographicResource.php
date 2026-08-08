<?php
namespace App\Filament\Resources;

use App\Filament\Resources\DemographicResource\Pages;
use App\Models\DemographicData;
use App\Support\BurnoutFeatures;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DemographicResource extends Resource
{
    protected static ?string $model = DemographicData::class;
    protected static ?string $navigationIcon = 'heroicon-o-identification';
    protected static ?string $slug = 'demographic-data';
    protected static ?int $navigationSort = 2;

    public static function getNavigationLabel(): string
    {
        return __('Demographic Data');
    }

    public static function getModelLabel(): string
    {
        return __('Demographic Data');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Demographic Data');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('User Management');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('user_id')->relationship('user','name')->required()->searchable()->label(__('Employee')),
            Forms\Components\TextInput::make('age')->numeric()->minValue(16)->maxValue(80)->label(__('Age')),
            Forms\Components\Select::make('gender')->options(array_combine(BurnoutFeatures::GENDER_OPTIONS, BurnoutFeatures::GENDER_OPTIONS))->label(__('Gender')),
            Forms\Components\Select::make('country')->options(array_combine(BurnoutFeatures::COUNTRY_OPTIONS, BurnoutFeatures::COUNTRY_OPTIONS))->label(__('Country')),
            Forms\Components\Select::make('job_role')->options(array_combine(BurnoutFeatures::JOB_ROLE_OPTIONS, BurnoutFeatures::JOB_ROLE_OPTIONS))->label(__('Job Role')),
            Forms\Components\Select::make('seniority_level')->options(array_combine(BurnoutFeatures::SENIORITY_OPTIONS, BurnoutFeatures::SENIORITY_OPTIONS))->label(__('Seniority')),
            Forms\Components\TextInput::make('experience_years')->label(__('Experience'))->numeric()->step(0.5),
            Forms\Components\TextInput::make('years_at_company')->label(__('At Company'))->numeric()->step(0.5),
            Forms\Components\Select::make('company_size')->options(array_combine(BurnoutFeatures::COMPANY_SIZE_OPTIONS, BurnoutFeatures::COMPANY_SIZE_OPTIONS))->label(__('Company Size')),
            Forms\Components\Select::make('industry')->options(array_combine(BurnoutFeatures::INDUSTRY_OPTIONS, BurnoutFeatures::INDUSTRY_OPTIONS))->label(__('Industry')),
            Forms\Components\Select::make('work_mode')->options(array_combine(BurnoutFeatures::WORK_MODE_OPTIONS, BurnoutFeatures::WORK_MODE_OPTIONS))->label(__('Work Mode')),
            Forms\Components\TextInput::make('salary_usd')->label(__('Salary in USD'))->numeric()->prefix('$'),
            Forms\Components\TextInput::make('team_size')->label(__('Team Size'))->numeric(),
            Forms\Components\Toggle::make('therapy_access')->label(__('Therapy Access')),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label(__('Employee'))
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),

                Tables\Columns\TextColumn::make('age')
                    ->label(__('Age'))
                    ->sortable()
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('gender')
                    ->label(__('Gender'))
                    ->badge()
                    ->color('info')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('country')
                    ->label(__('Country'))
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('job_role')
                    ->label(__('Job Role'))
                    ->searchable()
                    ->limit(20),

                Tables\Columns\TextColumn::make('company_size')
                    ->label(__('Company'))
                    ->badge()
                    ->color('gray')
                    ->alignCenter(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->slideOver()
                    ->modalHeading(fn ($record) => "{$record->user?->name} — " . __('Demographic Detail'))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel(__('Close'))
                    ->infolist(fn (DemographicData $record) => static::getDetailInfolist($record)),
            ])
            ->bulkActions([])
            ->defaultSort('user.name');
    }

    /**
     * Build the SlideOver detail Infolist with grouped sections.
     */
    public static function getDetailInfolist(DemographicData $record): array
    {
        return [
            Section::make(__('Personal Information'))
                ->description(__('Personal and contact data'))
                ->columns(2)
                ->schema([
                    TextEntry::make('user.name')
                        ->label(__('Name'))
                        ->icon('heroicon-o-user')
                        ->weight('semibold'),

                    TextEntry::make('user.email')
                        ->label(__('Email'))
                        ->icon('heroicon-o-envelope'),

                    TextEntry::make('age')
                        ->label(__('Age'))
                        ->icon('heroicon-o-calendar')
                        ->suffix(__('years')),

                    TextEntry::make('gender')
                        ->label(__('Gender'))
                        ->icon('heroicon-o-user-group')
                        ->badge()
                        ->color('info'),

                    TextEntry::make('country')
                        ->label(__('Country'))
                        ->icon('heroicon-o-globe-alt'),
                ]),

            Section::make(__('Career Information'))
                ->description(__('Career and work experience information'))
                ->columns(2)
                ->schema([
                    TextEntry::make('job_role')
                        ->label(__('Job Role'))
                        ->icon('heroicon-o-briefcase'),

                    TextEntry::make('industry')
                        ->label(__('Industry'))
                        ->icon('heroicon-o-building-office'),

                    TextEntry::make('seniority_level')
                        ->label(__('Seniority Level'))
                        ->icon('heroicon-o-arrow-trending-up'),

                    TextEntry::make('experience_years')
                        ->label(__('Years of Experience'))
                        ->icon('heroicon-o-clock')
                        ->suffix(__('years')),

                    TextEntry::make('years_at_company')
                        ->label(__('Years at Company'))
                        ->icon('heroicon-o-building-office-2')
                        ->suffix(__('years')),
                ]),

            Section::make(__('Company Information'))
                ->description(__('Company and compensation information'))
                ->columns(2)
                ->schema([
                    TextEntry::make('company_size')
                        ->label(__('Company Size'))
                        ->icon('heroicon-o-users')
                        ->badge()
                        ->color('gray'),

                    TextEntry::make('team_size')
                        ->label(__('Team Size'))
                        ->icon('heroicon-o-user-group')
                        ->suffix(__('people')),

                    TextEntry::make('work_mode')
                        ->label(__('Work Mode'))
                        ->icon('heroicon-o-computer-desktop')
                        ->badge()
                        ->color(fn ($state) => match ($state) {
                            'Remote' => 'success',
                            'Hybrid' => 'warning',
                            'On-site' => 'info',
                            default  => 'gray',
                        }),

                    TextEntry::make('salary_usd')
                        ->label(__('Salary in USD'))
                        ->icon('heroicon-o-banknotes')
                        ->money('usd'),
                ]),

            Section::make(__('Wellness Information'))
                ->description(__('Wellness and support information'))
                ->columns(2)
                ->schema([
                    IconEntry::make('therapy_access')
                        ->label(__('Therapy Access'))
                        ->icon(fn ($state) => $state ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                        ->color(fn ($state) => $state ? 'success' : 'danger')
                        ->boolean(),
                ]),
        ];
    }

    public static function getRelations(): array { return []; }

    public static function getPages(): array {
        return [
            'index'  => Pages\ListDemographics::route('/'),
            'create' => Pages\CreateDemographic::route('/create'),
            'edit'   => Pages\EditDemographic::route('/{record}/edit'),
        ];
    }
}
