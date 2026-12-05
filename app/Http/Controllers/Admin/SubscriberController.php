<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;

class SubscriberController extends Controller
{
    public function index()
    {
        return view('admin.subscribers', ['subscribers' => Subscriber::latest()->paginate(30)]);
    }

    public function export()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['email', 'subscribed_at'], escape: '');
            foreach (Subscriber::where('is_active', true)->orderBy('id')->cursor() as $s) {
                // Stop spreadsheet programs treating a value as a formula.
                $email = preg_match('/^[=+\-@]/', $s->email) ? "'".$s->email : $s->email;
                fputcsv($out, [$email, $s->created_at->toDateString()], escape: '');
            }
            fclose($out);
        }, 'subscribers.csv', ['Content-Type' => 'text/csv']);
    }

    public function destroy(Subscriber $subscriber)
    {
        $subscriber->delete();

        return back()->with('success', 'Subscriber removed.');
    }
}
