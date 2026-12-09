<?php

namespace App\Services;

use App\Dto\DtoCrmFeedback;
use App\Models\CrmFeedback;

class CrmFeedbackService
{
    public function store(DtoCrmFeedback $dto): CrmFeedback
    {
        return CrmFeedback::query()->create([
            'name' => $dto->name,
            'city' => $dto->city,
            'email' => $dto->email,
            'phone' => $dto->phone,
            'message' => $dto->message,
            'image' => $dto->image,
            'pdf' => $dto->pdf,
            'site' => $dto->site,
            'prompt' => $dto->prompt,
            'source' => $dto->source ?? 0,
        ]);
    }
}
