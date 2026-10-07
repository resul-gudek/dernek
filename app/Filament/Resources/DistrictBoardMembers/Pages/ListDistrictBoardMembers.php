<?php

namespace App\Filament\Resources\DistrictBoardMembers\Pages;

use App\Filament\Resources\DistrictBoardMembers\DistrictBoardMemberResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDistrictBoardMembers extends ListRecords
{
    protected static string $resource = DistrictBoardMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
