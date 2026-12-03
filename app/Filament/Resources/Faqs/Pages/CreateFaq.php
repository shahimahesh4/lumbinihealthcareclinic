<?php

namespace App\Filament\Resources\Faqs\Pages;

use App\Filament\Resources\Faqs\FaqResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFaq extends CreateRecord
{
    protected static string $resource = FaqResource::class;

    public function getTitle(): string
    {
        return 'Create FAQ';
    }

    public function getSubheading(): ?string
    {
        return 'Add a patient question and publish it when the answer is ready.';
    }
}
