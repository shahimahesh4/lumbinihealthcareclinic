<?php

namespace App\Filament\Resources\Services\Pages;

use App\Filament\Resources\Services\ServiceResource;
use App\Models\Service;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ManageServices extends ManageRecords
{
    protected static string $resource = ServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->slideOver(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'published' => Tab::make('Published')
                ->icon('heroicon-o-sparkles')
                ->badge(Service::published()->count())
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->published()->whereNull('deleted_at')),
            'drafts' => Tab::make('Drafts')
                ->icon('heroicon-o-document')
                ->badge(Service::query()->where('status', 'draft')->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'draft')->whereNull('deleted_at')),
            'trashed' => Tab::make('Trash')
                ->icon('heroicon-o-trash')
                ->badge(Service::onlyTrashed()->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->onlyTrashed()),
        ];
    }
}
