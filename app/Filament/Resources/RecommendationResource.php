<?php
namespace App\Filament\Resources;
use App\Filament\Resources\RecommendationResource\Pages;
use App\Models\Recommendation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RecommendationResource extends Resource
{
    protected static ?string $model = Recommendation::class;

    // Menu removed per admin panel revision — Recommendations consolidated into Burnout History.
    protected static bool $shouldRegisterNavigation = false;

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('user_id')->relationship('user','name')->required()->searchable()->label(__('Employee')),
            Forms\Components\TextInput::make('title')->required()->maxLength(255)->label(__('Title')),
            Forms\Components\Textarea::make('description')->rows(3)->required()->label(__('Description')),
            Forms\Components\Select::make('category')
                ->options([
                    'sleep' => __('Sleep'),
                    'exercise' => __('Exercise'),
                    'work' => __('Work'),
                    'mental' => __('Mental'),
                    'social' => __('Social'),
                    'nutrition' => __('Nutrition'),
                    'general' => __('General'),
                ])
                ->required()
                ->label(__('Category')),
            Forms\Components\Select::make('priority')
                ->options([
                    'high' => __('Priority High'),
                    'medium' => __('Priority Medium'),
                    'low' => __('Priority Low'),
                ])->required()
                ->label(__('Priority')),
            Forms\Components\Toggle::make('is_completed')->label(__('Completed')),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')->label(__('Employee'))->searchable()->sortable(),
                Tables\Columns\TextColumn::make('title')->label(__('Title'))->limit(50)->searchable(),
                Tables\Columns\TextColumn::make('category')->label(__('Category'))->badge()->color(fn($state) => 'info'),
                Tables\Columns\TextColumn::make('priority')->label(__('Priority'))->badge()
                    ->color(fn($state) => match($state) {'high'=>'danger','medium'=>'warning','low'=>'success',default=>'gray'})
                    ->formatStateUsing(fn($state) => match($state) {
                        'high' => __('Priority High'),
                        'medium' => __('Priority Medium'),
                        'low' => __('Priority Low'),
                        default => $state,
                    }),
                Tables\Columns\IconColumn::make('is_completed')->boolean()->label(__('Done')),
                Tables\Columns\TextColumn::make('created_at')->label(__('Created at'))->dateTime('d M Y')->sortable(),
            ])
            ->defaultSort('created_at','desc')
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'sleep' => __('Sleep'),
                        'exercise' => __('Exercise'),
                        'work' => __('Work'),
                        'mental' => __('Mental'),
                        'social' => __('Social'),
                        'nutrition' => __('Nutrition'),
                    ])
                    ->label(__('Category')),
                Tables\Filters\SelectFilter::make('priority')
                    ->options([
                        'high' => __('Priority High'),
                        'medium' => __('Priority Medium'),
                        'low' => __('Priority Low'),
                    ])
                    ->label(__('Priority')),
            ])
->actions([Tables\Actions\ViewAction::make()])
            ->bulkActions([]);
    }

    public static function getRelations(): array { return []; }
    public static function getPages(): array {
        return [
            'index'  => Pages\ListRecommendations::route('/'),
            'create' => Pages\CreateRecommendation::route('/create'),
            'edit'   => Pages\EditRecommendation::route('/{record}/edit'),
        ];
    }
}
