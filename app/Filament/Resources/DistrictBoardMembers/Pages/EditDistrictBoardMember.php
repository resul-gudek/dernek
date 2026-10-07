<?php

namespace App\Filament\Resources\DistrictBoardMembers\Pages;

use App\Filament\Resources\DistrictBoardMembers\DistrictBoardMemberResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDistrictBoardMember extends EditRecord
{
    protected static string $resource = DistrictBoardMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
