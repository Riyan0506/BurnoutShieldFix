<?php

namespace App\Filament\Pages;

use App\Models\User;
use App\Models\Assessment;
use App\Models\PredictionResult;
use App\Models\Recommendation;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;

class BurnoutHistory extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?int $navigationSort = 5;
    protected static ?string $slug = 'burnout-history';

    public function getTitle(): string
    {
        return __('Burnout History');
    }

    public static function getNavigationLabel(): string
    {
        return __('Burnout History');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('Monitoring');
    }

    protected static string $view = 'filament.pages.burnout-history';

    /** @var string */
    public string $search = '';

    /**
     * URL parameter to auto-expand a specific employee's accordion.
     * Set by BurnoutAlertList "View" action: ?focus=user_id
     */
    #[Url]
    public ?string $focus = null;

    /**
     * Risk Level color map — per project spec:
     *   Low      = #22C55E  (green)
     *   Moderate = #FACC15  (yellow)
     *   High     = #EF4444  (red)
     *   Severe   = #991B1B  (dark red)
     */
    public static function riskColor(string $level): array
    {
        return match ($level) {
            'Severe'   => [
                'badge'    => 'bg-[#991B1B] dark:bg-red-600 text-white',
                'bg'       => 'bg-red-50 dark:bg-red-900/20',
                'bg_card'  => 'bg-red-50 dark:bg-red-900/10',
                'text'     => 'text-[#991B1B] dark:text-red-300',
                'text_bold'=> 'text-[#991B1B] dark:text-white font-semibold',
                'border'   => 'border-red-200 dark:border-red-800/50',
                'btn'      => 'bg-[#991B1B] hover:bg-red-900 text-white',
                'muted'    => 'text-red-600 dark:text-red-400',
                'progress' => 'bg-[#991B1B] dark:bg-red-600',
                'progress_bg' => 'bg-red-100 dark:bg-red-900/30',
                'bar_fill' => '#991B1B',
                'bar_track'=> '#7f1d1d',
            ],
            'High'     => [
                'badge'    => 'bg-[#EF4444] dark:bg-red-500 text-white',
                'bg'       => 'bg-red-50 dark:bg-red-900/20',
                'bg_card'  => 'bg-red-50 dark:bg-red-900/10',
                'text'     => 'text-[#EF4444] dark:text-red-300',
                'text_bold'=> 'text-[#EF4444] dark:text-white font-semibold',
                'border'   => 'border-red-200 dark:border-red-800/50',
                'btn'      => 'bg-[#EF4444] hover:bg-red-700 text-white',
                'muted'    => 'text-red-600 dark:text-red-400',
                'progress' => 'bg-[#EF4444] dark:bg-red-500',
                'progress_bg' => 'bg-red-100 dark:bg-red-900/30',
                'bar_fill' => '#EF4444',
                'bar_track'=> '#dc2626',
            ],
            'Moderate' => [
                'badge'    => 'bg-[#FACC15] dark:bg-yellow-400 text-gray-900 dark:text-gray-900',
                'bg'       => 'bg-yellow-50 dark:bg-yellow-900/20',
                'bg_card'  => 'bg-yellow-50 dark:bg-yellow-900/10',
                'text'     => 'text-[#CA8A04] dark:text-yellow-300',
                'text_bold'=> 'text-[#CA8A04] dark:text-yellow-300 font-semibold',
                'border'   => 'border-yellow-200 dark:border-yellow-800/50',
                'btn'      => 'bg-[#FACC15] hover:bg-yellow-600 text-gray-900',
                'muted'    => 'text-yellow-700 dark:text-yellow-400',
                'progress' => 'bg-[#FACC15] dark:bg-yellow-400',
                'progress_bg' => 'bg-yellow-100 dark:bg-yellow-900/30',
                'bar_fill' => '#FACC15',
                'bar_track'=> '#a16207',
            ],
            default    => [
                'badge'    => 'bg-[#22C55E] dark:bg-green-500 text-white',
                'bg'       => 'bg-emerald-50 dark:bg-emerald-900/20',
                'bg_card'  => 'bg-emerald-50 dark:bg-emerald-900/10',
                'text'     => 'text-[#15803D] dark:text-emerald-300',
                'text_bold'=> 'text-[#15803D] dark:text-green-400 font-semibold',
                'border'   => 'border-emerald-200 dark:border-emerald-800/50',
                'btn'      => 'bg-[#22C55E] hover:bg-emerald-700 text-white',
                'muted'    => 'text-emerald-600 dark:text-emerald-400',
                'progress' => 'bg-[#22C55E] dark:bg-green-500',
                'progress_bg' => 'bg-emerald-100 dark:bg-emerald-900/30',
                'bar_fill' => '#22C55E',
                'bar_track'=> '#15803d',
            ],
        };
    }

    public function getViewData(): array
    {
        $query = User::where('role', 'employee')
            ->whereHas('assessments', fn ($q) => $q->whereHas('prediction'))
            ->orderBy('name');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('email', 'like', "%{$this->search}%");
            });
        }

        // Load all needed relations in one query
        $employees = $query->with([
            'demographic',
            'assessments' => function ($q) {
                $q->latest()
                  ->with([
                      'prediction.recommendations.calendarEvent',
                  ]);
            },
        ])->get();

        return compact('employees');
    }

    // For search, we don't need pagination reset since BurnoutHistory is a Page (not a table).
    // Livewire's wire:model.live.debounce.300ms handles reactivity automatically.
}