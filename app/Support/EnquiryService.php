<?php

namespace App\Support;

use App\Mail\NewEnquiry;
use App\Models\Enquiry;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class EnquiryService
{
    public function create(string $type, array $data, ?Collection $lines = null): Enquiry
    {
        $enquiry = DB::transaction(function () use ($type, $data, $lines) {
            $enquiry = Enquiry::create($data + [
                'reference' => 'PPM-'.date('ymd').'-'.Str::upper(Str::random(5)),
                'type' => $type,
                'status' => 'new',
                'user_id' => auth()->id(),
                'total' => $lines?->sum('subtotal') ?? 0,
            ]);

            foreach ($lines ?? [] as $line) {
                $enquiry->items()->create([
                    'product_id' => $line->product->id,
                    'name' => $line->product->name,
                    'sku' => $line->product->sku,
                    'price' => $line->product->price,
                    'qty' => $line->qty,
                ]);
            }

            return $enquiry;
        });

        // A mail problem must never lose the enquiry, which is already saved.
        if (filter_var(setting('notify_email'), FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::to(setting('notify_email'))->send(new NewEnquiry($enquiry));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return $enquiry;
    }

    public function whatsappLink(Enquiry $enquiry): string
    {
        $text = "Hello ".setting('company_name').", I would like a price on:\n";
        foreach ($enquiry->items as $item) {
            $text .= "- {$item->qty} x {$item->name}".($item->sku ? " ({$item->sku})" : '')."\n";
        }
        $text .= "\nRef: {$enquiry->reference}\nName: {$enquiry->name}";
        if ($enquiry->location) {
            $text .= "\nDeliver to: {$enquiry->location}";
        }

        return whatsapp_url($text);
    }
}
