<?php
namespace App\Actions\Dispute;

use App\Models\Dispute;
use App\Services\TextNgService;
use App\Services\TwilioService;
use App\DTOs\Dispute\UpdateDisputeStatusDTO;
use App\Events\Dispute\DisputeStatusUpdatedEvent;

class UpdateDisputeStatusAction
{
    protected TextNgService $textNg;
    protected TwilioService $twilio;

    public function __construct(TextNgService $textNg, TwilioService $twilio)
    {
        $this->textNg = $textNg;
        $this->twilio = $twilio;
    }

    public function execute(UpdateDisputeStatusDTO $dto): Dispute
    {
        $dispute = Dispute::findOrFail($dto->dispute_id);
        $dispute->update(['status' => $dto->action]);

        new DisputeStatusUpdatedEvent($dispute, $dto->action, $this->textNg, $this->twilio);

        return $dispute;
    }
}
