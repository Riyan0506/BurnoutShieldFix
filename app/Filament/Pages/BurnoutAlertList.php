<?php

namespace App\Filament\Pages;

use App\Models\PredictionResult;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;

class BurnoutAlertList extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-bell-alert';
    protected static ?int $navigationSort = 1;
    protected static string $view = 'filament.pages.burnout-alert-list';
    protected static ?string $slug = 'burnout-alerts';

    public function getTitle(): string
    {
        return __('Burnout Alerts');
    }

    public static function getNavigationLabel(): string
    {
        return __('Burnout Alerts');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('Monitoring');
    }

    /** Accepts a user_id from URL to auto-expand that employee in BurnoutHistory */
    #[Url]
    public ?string $focusUserId = null;

    public static function getNavigationBadge(): ?string
    {
        $severeCount = PredictionResult::where('risk_level', 'Severe')->count();
        return $severeCount > 0 ? (string) $severeCount : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    /**
     * Per project spec: Risk Level colors
     *  Low      = #22C55E (green)
     *  Moderate = #FACC15 (yellow)
     *  High     = #EF4444 (red)
     *  Severe   = #991B1B (dark red)
     */
    public static function riskColorHex(string $level): string
    {
        return match ($level) {
            'Severe'   => '#991B1B',
            'High'     => '#EF4444',
            'Moderate' => '#FACC15',
            'Low'      => '#22C55E',
            default    => '#6B7280',
        };
    }

    public static function riskTextOnColor(string $level): string
    {
        // Yellow needs dark text; others use white.
        return $level === 'Moderate' ? '#1F2937' : '#FFFFFF';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                PredictionResult::query()
                    ->with(['user', 'recommendations', 'assessment'])
                    ->whereHas('user', fn (Builder $q) => $q->where('role', 'employee'))
            )
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label(__('Employee'))
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->size('sm'),

                Tables\Columns\TextColumn::make('burnout_probability')
                    ->label(__('Burnout %'))
                    ->formatStateUsing(fn ($state) => number_format($state, 1) . '%')
                    ->sortable()
                    ->weight('bold')
                    ->color(fn ($state) => $state >= 70 ? 'danger' : ($state >= 50 ? 'warning' : ($state >= 30 ? 'warning' : 'success'))),

                Tables\Columns\TextColumn::make('risk_level')
                    ->label(__('Risk Level'))
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        __('Severe')   => 'danger',
                        __('High')     => 'danger',
                        __('Moderate') => 'warning',
                        __('Low')      => 'success',
                        default    => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => __($state))
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('Prediction Date'))
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->size('sm'),

                Tables\Columns\TextColumn::make('recommendations_count')
                    ->label(__('Recommendations'))
                    ->counts('recommendations')
                    ->badge()
                    ->color(fn ($state) => $state > 0 ? 'success' : 'gray')
                    ->formatStateUsing(fn ($state) => $state > 0 ? $state . ' ' . __('Active') : __('None')),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('risk_level')
                    ->label(__('Risk Level'))
                    ->options([
                        __('Severe')   => __('Severe'),
                        __('High')     => __('High'),
                        __('Moderate') => __('Moderate'),
                        __('Low')      => __('Low'),
                    ])
                    ->query(function (Builder $query, array $data) {
                        if (! $data['value']) return;
                        $query->where('risk_level', $data['value']);
                    }),

                Tables\Filters\SelectFilter::make('recommendation_status')
                    ->label(__('Recommendation Status'))
                    ->options([
                        'has_recommendations' => __('Has Recommendations'),
                        'no_recommendations'  => __('No Recommendations'),
                    ])
                    ->query(function (Builder $query, array $data) {
                        if (! $data['value']) return;
                        if ($data['value'] === 'has_recommendations') {
                            $query->whereHas('recommendations');
                        } else {
                            $query->whereDoesntHave('recommendations');
                        }
                    }),

                Tables\Filters\SelectFilter::make('user_id')
                    ->label(__('Employee'))
                    ->relationship('user', 'name', fn (Builder $query) => $query->where('role', 'employee'))
                    ->searchable()
                    ->preload()
                    ->query(function (Builder $query, array $data) {
                        if (! $data['value']) return;
                        $query->where('user_id', $data['value']);
                    }),

                Tables\Filters\Filter::make('prediction_date')
                    ->label(__('Prediction Date'))
                    ->form([
                        \Filament\Forms\Components\DatePicker::make('date_from')->label(__('From Date')),
                        \Filament\Forms\Components\DatePicker::make('date_to')->label(__('To Date')),
                    ])
                    ->query(function (Builder $query, array $data) {
                        if (! empty($data['date_from'])) {
                            $query->whereDate('created_at', '>=', $data['date_from']);
                        }
                        if (! empty($data['date_to'])) {
                            $query->whereDate('created_at', '<=', $data['date_to']);
                        }
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('view_detail')
                    ->label(__('View'))
                    ->icon('heroicon-o-eye')
                    ->color('primary')
                    ->url(fn (PredictionResult $record) => url('/admin/burnout-history?focus=' . $record->user_id))
                    ->openUrlInNewTab(false),
            ])
            ->bulkActions([])
            ->emptyStateHeading(__('No burnout data available'))
            ->emptyStateDescription(__('Employee assessments will appear here once completed.'))
            ->emptyStateIcon('heroicon-o-bell-alert');
    }
}
