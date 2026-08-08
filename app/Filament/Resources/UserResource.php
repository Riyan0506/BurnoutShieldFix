<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return __('Users');
    }

    public static function getModelLabel(): string
    {
        return __('User');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Users');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('User Management');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make(__('Account Information'))
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('email')
                        ->email()
                        ->required()
                        ->unique(ignoreRecord: true),

                    Forms\Components\Select::make('role')
                        ->options([
                            'admin' => __('Admin'),
                            'employee' => __('Employee'),
                        ])
                        ->required()
                        ->label(__('Role')),

                    Forms\Components\Toggle::make('is_active')
                        ->label(__('Active'))
                        ->default(true),

                    Forms\Components\TextInput::make('password')
                        ->password()
                        ->maxLength(255)
                        ->dehydrated(fn(?string $state): bool => filled($state))
                        ->required(fn(string $operation): bool => $operation === 'create'),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label(__('Name'))->searchable()->sortable(),
                Tables\Columns\TextColumn::make('email')->label(__('Email'))->searchable(),
                Tables\Columns\TextColumn::make('role')
                    ->label(__('Role'))
                    ->badge()
                    ->color(fn($state) => match($state) {'admin'=>'primary','employee'=>'success',default=>'gray'})
                    ->formatStateUsing(fn($state) => $state === 'admin' ? __('Admin') : __('Employee')),
                Tables\Columns\IconColumn::make('is_active')->boolean()->label(__('Active')),
                Tables\Columns\TextColumn::make('assessments_count')->label(__('Assessments'))
                    ->counts('assessments')->sortable(),
                Tables\Columns\TextColumn::make('avg_burnout')
                    ->label(__('Average Burnout'))
                    ->sortable()
                    ->getStateUsing(function ($record) {
                        $avg = round((float) ($record->avg_burnout ?? 0), 1);
                        $riskLevel = match (true) {
                            $avg >= 70 => __('Severe'),
                            $avg >= 50 => __('High'),
                            $avg >= 30 => __('Moderate'),
                            default    => __('Low'),
                        };
                        $badgeColor = match ($riskLevel) {
                            __('Severe') => 'danger',
                            __('High')   => 'warning',
                            __('Moderate') => 'warning',
                            __('Low')    => 'success',
                        };
                        return view('filament.tables.columns.burnout-cell', [
                            'value'      => $avg,
                            'riskLevel'  => $riskLevel,
                            'badgeColor' => $badgeColor,
                        ])->render();
                    })
                    ->html(),
                Tables\Columns\TextColumn::make('created_at')->label(__('Created at'))->dateTime('d M Y')->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->options(['admin' => __('Admin'), 'employee' => __('Employee')])
                    ->label(__('Role')),
            ])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getRelations(): array
    {
        return [];
    }
    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit'   => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
