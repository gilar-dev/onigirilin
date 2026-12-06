<?php

namespace App\Mail;

use App\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class ReviewSubmitted extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 60;

    public function __construct(public Review $review)
    {
        $this->afterCommit();
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Onigirilin · Ulasan pelanggan baru');
    }

    public function content(): Content
    {
        return new Content(view: 'mail.review-submitted');
    }

    /**
     * Identify the failed notification without copying customer comments
     * or raw provider responses into this log entry.
     */
    public function failed(Throwable $exception): void
    {
        Log::error('Pengiriman email notifikasi ulasan gagal.', [
            'review_id' => $this->review->getKey(),
            'mailer' => $this->mailer ?? config('mail.default'),
            'exception_class' => $exception::class,
            'exception_code' => $exception->getCode(),
        ]);
    }
}
