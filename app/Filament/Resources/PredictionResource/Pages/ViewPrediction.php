<?php

namespace App\Filament\Resources\PredictionResource\Pages;

use App\Filament\Resources\PredictionResource;
use App\Models\PredictionResult;
use Filament\Actions;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class ViewPrediction extends ViewRecord
{
    protected static string $resource = PredictionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('back')
                ->label('Back to List')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(PredictionResource::getUrl('index')),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->record($this->getRecord())
            ->schema([
                Section::make('Employee Information')
                    ->schema([
                        TextEntry::make('user.name')
                            ->label('Employee Name')
                            ->weight('bold')
                            ->size('lg'),
                        TextEntry::make('user.email')
                            ->label('Email')
                            ->color('gray'),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Section::make('Prediction Details')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Prediction Date')
                            ->dateTime('d M Y, H:i')
                            ->weight('semibold'),
                        TextEntry::make('risk_level')
                            ->label('Risk Level')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'Severe' => 'danger',
                                'High' => 'warning',
                                'Moderate' => 'warning',
                                'Low' => 'success',
                                default => 'gray',
                            }),
                        TextEntry::make('burnout_probability')
                            ->label('Burnout Probability')
                            ->formatStateUsing(fn ($state) => number_format($state, 2) . '%')
                            ->weight('bold')
                            ->color(fn ($state) => $state >= 70 ? 'danger' : ($state >= 50 ? 'warning' : ($state >= 30 ? 'warning' : 'success'))),
                        TextEntry::make('model_used')
                            ->label('ML Model Used')
                            ->badge()
                            ->color('info'),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Section::make('Assessment Summary')
                    ->schema([
                        TextEntry::make('assessment.stress_score')
                            ->label('Stress Score'),
                        TextEntry::make('assessment.phq9_score')
                            ->label('PHQ-9 Score'),
                        TextEntry::make('assessment.gad7_score')
                            ->label('GAD-7 Score'),
                        TextEntry::make('assessment.sleep_hours')
                            ->label('Sleep Hours'),
                        TextEntry::make('assessment.work_hours_per_week')
                            ->label('Work Hours/Week'),
                        TextEntry::make('assessment.job_satisfaction')
                            ->label('Job Satisfaction'),
                    ])
                    ->columns(3)
                    ->collapsible(),

                Section::make('Top Contributing Factors')
                    ->schema([
                        RepeatableEntry::make('top_risk_factors')
                            ->label('')
                            ->schema([
                                TextEntry::make('')
                                    ->formatStateUsing(fn ($state) => is_array($state) ? ($state['factor'] ?? ($state[0] ?? json_encode($state))) : (is_string($state) ? $state : json_encode($state)))
                                    ->weight('semibold'),
                            ])
                            ->contained(false),
                    ])
                    ->collapsible(),

                Section::make('Recommendations')
                    ->schema([
                        RepeatableEntry::make('recommendations')
                            ->label('')
                            ->schema([
                                TextEntry::make('title')
                                    ->label('')
                                    ->weight('semibold'),
                                TextEntry::make('description')
                                    ->label('')
                                    ->color('gray')
                                    ->columnSpanFull(),
                                TextEntry::make('category')
                                    ->label('Category')
                                    ->badge()
                                    ->formatStateUsing(fn ($state) => ucfirst($state ?? 'General')),
                                TextEntry::make('priority')
                                    ->label('Priority')
                                    ->badge()
                                    ->color(fn ($state) => match (strtolower($state ?? '')) {
                                        'high' => 'danger',
                                        'medium' => 'warning',
                                        'low' => 'success',
                                        default => 'gray',
                                    }),
                                IconEntry::make('is_completed')
                                    ->label('Status')
                                    ->icon(fn (bool $state) => $state ? 'heroicon-o-check-circle' : 'heroicon-o-clock')
                                    ->color(fn (bool $state) => $state ? 'success' : 'gray'),
                            ])
                            ->contained(false),
                    ])
                    ->collapsible(),
            ]);
    }
}
