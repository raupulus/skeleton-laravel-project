<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\SettingResource\Pages;

use App\Filament\Admin\Resources\SettingResource;
use App\Models\Setting;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

/**
 * Listado de configuraciones agrupadas mediante pestañas (tabs) por grupo.
 */
class ListSettings extends ListRecords
{
    protected static string $resource = SettingResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }

    /**
     * Genera una pestaña por cada grupo de configuración existente más una vista global.
     *
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        /** @var array<string, int> $countsByGroup */
        $countsByGroup = Setting::query()
            ->selectRaw('"group", COUNT(*) as aggregate')
            ->whereNotNull('group')
            ->groupBy('group')
            ->pluck('aggregate', 'group')
            ->map(static fn (mixed $count): int => (int) $count)
            ->all();

        $preferredOrder = [
            'general' => ['label' => __('filament.setting_group_general'), 'icon' => 'heroicon-o-cog-6-tooth'],
            'contact' => ['label' => __('filament.setting_group_contact'), 'icon' => 'heroicon-o-phone'],
            'social' => ['label' => __('filament.setting_group_social'), 'icon' => 'heroicon-o-share'],
            'seo' => ['label' => __('filament.setting_group_seo'), 'icon' => 'heroicon-o-magnifying-glass'],
        ];

        $tabs = [];

        foreach ($preferredOrder as $group => $meta) {
            if (! array_key_exists($group, $countsByGroup)) {
                continue;
            }

            $tabs[$group] = Tab::make($meta['label'])
                ->icon($meta['icon'])
                ->badge($countsByGroup[$group])
                ->modifyQueryUsing(static fn (Builder $query): Builder => $query->where('group', $group));
        }

        // Añadir dinámicamente cualquier otro grupo personalizado creado en BD
        foreach ($countsByGroup as $group => $count) {
            if (isset($tabs[$group])) {
                continue;
            }

            $tabs[$group] = Tab::make(Str::headline((string) $group))
                ->icon('heroicon-o-folder')
                ->badge($count)
                ->modifyQueryUsing(static fn (Builder $query): Builder => $query->where('group', $group));
        }

        $totalCount = array_sum($countsByGroup);
        $tabs['all'] = Tab::make(__('filament.setting_group_all'))
            ->icon('heroicon-o-squares-2x2')
            ->badge($totalCount);

        return $tabs;
    }
}
