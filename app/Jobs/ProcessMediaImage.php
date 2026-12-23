<?php

namespace App\Jobs;

use App\Models\Media;
use App\Services\MediaService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProcessMediaImage implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $mediaId,
        public string $temporaryPath,
    ) {}

    public function handle(MediaService $media): void
    {
        $record = Media::query()->find($this->mediaId);

        if (! $record) {
            Storage::disk('local')->delete($this->temporaryPath);

            return;
        }

        $absolute = Storage::disk('local')->path($this->temporaryPath);
        $media->processImage($record, $absolute);
        Storage::disk('local')->delete($this->temporaryPath);
    }

    public function failed(Throwable $exception): void
    {
        Media::query()->whereKey($this->mediaId)->update(['status' => 'failed']);
        Storage::disk('local')->delete($this->temporaryPath);
    }
}
