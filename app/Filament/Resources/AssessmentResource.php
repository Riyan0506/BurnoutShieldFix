<?php
namespace App\Filament\Resources;
use App\Filament\Resources\AssessmentResource\Pages;
use App\Models\Assessment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AssessmentResource extends Resource
{
    protected static ?string $model = Assessment::class;

    // Menu removed per admin panel revision — Assessments consolidated into Burnout History.
    protected static bool $shouldRegisterNavigation = false;

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make(__('Work Data'))->schema([
                Forms\Components\Select::make('user_id')->relationship('user','name')->required()->searchable()->label(__('Employee')),
                Forms\Components\TextInput::make('work_hours_per_week')->numeric()->required()->label(__('Work Hrs/Wk')),
                Forms\Components\TextInput::make('meetings_per_day')->numeric()->required()->label(__('Meetings/Day')),
                Forms\Components\TextInput::make('vacation_days_taken')->numeric()->required()->label(__('Vacation Days')),
                Forms\Components\TextInput::make('deadline_pressure_score')->numeric()->minValue(1)->maxValue(10)->required()->label(__('Deadline Press')),
                Forms\Components\TextInput::make('autonomy_score')->numeric()->minValue(1)->maxValue(10)->required()->label(__('Autonomy')),
            ])->columns(2),
            Forms\Components\Section::make(__('Wellness'))->schema([
                Forms\Components\TextInput::make('job_satisfaction')->numeric()->minValue(1)->maxValue(10)->required()->label(__('Job Satisfaction')),
                Forms\Components\TextInput::make('manager_support')->numeric()->minValue(1)->maxValue(10)->required()->label(__('Manager Support')),
                Forms\Components\TextInput::make('work_life_balance')->numeric()->minValue(1)->maxValue(10)->required()->label(__('Work-Life Balance')),
                Forms\Components\TextInput::make('sleep_hours')->numeric()->required()->label(__('Sleep Hours')),
                Forms\Components\TextInput::make('physical_activity_days')->numeric()->required()->label(__('Exercise Days')),
                Forms\Components\TextInput::make('social_support_score')->numeric()->minValue(1)->maxValue(10)->required()->label(__('Social Support')),
                Forms\Components\Toggle::make('uses_therapy')->label(__('Uses Therapy')),
                Forms\Components\Toggle::make('seeks_mental_health_support')->label(__('Seeks MH Support')),
                Forms\Components\Toggle::make('job_change_intention')->label(__('Job Change Intent')),
                Forms\Components\Toggle::make('ai_tools_daily')->label(__('AI Tools Daily')),
            ])->columns(2),
            Forms\Components\Section::make(__('Psychological Scores'))->schema([
                Forms\Components\TextInput::make('stress_score')->numeric()->minValue(1)->maxValue(10)->required()->label(__('Stress Score')),
                Forms\Components\TextInput::make('gad7_score')->label(__('GAD-7 Score'))->numeric()->minValue(0)->maxValue(21)->required(),
                Forms\Components\TextInput::make('phq9_score')->label(__('PHQ-9 Score'))->numeric()->minValue(0)->maxValue(27)->required(),
            ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')->label(__('Employee'))->searchable()->sortable(),
                Tables\Columns\TextColumn::make('work_hours_per_week')->label(__('Work Hrs/Wk'))->sortable(),
                Tables\Columns\TextColumn::make('stress_score')->label(__('Stress'))->sortable(),
                Tables\Columns\TextColumn::make('gad7_score')->label(__('GAD-7'))->sortable(),
                Tables\Columns\TextColumn::make('phq9_score')->label(__('PHQ-9'))->sortable(),
                Tables\Columns\TextColumn::make('prediction.risk_level')->label(__('Risk Level'))
                    ->badge()
                    ->color(fn($state) => match($state) {
                        __('Severe')=>'danger',__('High')=>'warning',__('Moderate')=>'warning',__('Low')=>'success',default=>'gray'
                    })
                    ->formatStateUsing(fn($state) => __($state)),
                Tables\Columns\TextColumn::make('created_at')->label(__('Created at'))->dateTime('d M Y')->sortable(),
            ])
            ->defaultSort('created_at','desc')
            ->filters([
                Tables\Filters\SelectFilter::make('risk_level')
                    ->label(__('Risk Level'))
                    ->options([
                        __('Low') => __('Low'),
                        __('Moderate') => __('Moderate'),
                        __('High') => __('High'),
                        __('Severe') => __('Severe'),
                    ])
                    ->query(function ($query, array $data) {
                        $value = $data['value'] ?? null;

                        return $query
                            ->when($value, fn ($q) => $q->whereHas('prediction', function ($predictionsQuery) use ($value) {
                                $predictionsQuery->where('risk_level', $value);
                            }));
                    }),
            ])
            ->actions([Tables\Actions\ViewAction::make()])
            ->bulkActions([]);
    }

    public static function getRelations(): array { return []; }
    public static function getPages(): array {
        return [
            'index'  => Pages\ListAssessments::route('/'),
            'create' => Pages\CreateAssessment::route('/create'),
            'edit'   => Pages\EditAssessment::route('/{record}/edit'),
        ];
    }
}
