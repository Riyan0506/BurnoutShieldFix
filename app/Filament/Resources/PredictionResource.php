<?php
namespace App\Filament\Resources;
use App\Filament\Resources\PredictionResource\Pages;
use App\Models\PredictionResult;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PredictionResource extends Resource
{
    protected static ?string $model = PredictionResult::class;

    // Menu removed per admin panel revision — Prediction Results consolidated into Burnout History.
    protected static bool $shouldRegisterNavigation = false;

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function form(Form $form): Form { return $form->schema([]); }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')->label(__('Employee'))->searchable()->sortable(),
                Tables\Columns\TextColumn::make('risk_level')
                    ->label(__('Risk Level'))
                    ->badge()
                    ->color(fn ($state) => match($state) {__('Severe')=>'danger',__('High')=>'warning',__('Moderate')=>'warning',__('Low')=>'success',default=>'gray'})
                    ->formatStateUsing(fn ($state) => __($state)),
                Tables\Columns\TextColumn::make('burnout_probability')->label(__('Burnout %'))
                    ->formatStateUsing(fn ($state) => number_format($state, 2).'%')->sortable(),
                Tables\Columns\TextColumn::make('model_used')->label(__('Model Used'))->badge()->color(fn($state) => 'info'),
                Tables\Columns\TextColumn::make('recommendations_count')->label(__('Recommendations'))->counts('recommendations'),
                Tables\Columns\TextColumn::make('created_at')->label(__('Created at'))->dateTime('d M Y, H:i')->sortable(),
            ])
            ->defaultSort('created_at','desc')
            ->filters([
                Tables\Filters\SelectFilter::make('risk_level')
                    ->label(__('Risk Level'))
                    ->options([
                        __('Severe') => __('Severe'),
                        __('High') => __('High'),
                        __('Moderate') => __('Moderate'),
                        __('Low') => __('Low'),
                    ]),
            ])
            ->actions([Tables\Actions\ViewAction::make()])
            ->bulkActions([]);
    }

    public static function getRelations(): array { return []; }
    public static function getPages(): array {
        return [
            'index' => Pages\ListPredictions::route('/'),
            'view'  => Pages\ViewPrediction::route('/{record}'),
        ];
    }
}
