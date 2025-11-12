<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Registration;
use App\Models\User;
use App\Notifications\GuideNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function approve($id)
    {
        $registration = Registration::findOrFail($id);
        $registration->status = 'approved';
        $registration->save();

        $registration->user->notify(new GuideNotification(
            "Pendaftaranmu untuk program {$registration->program->name} telah dikonfirmasi!",
            $registration->user->phone 
        ));

        return back()->with('success', 'Pendaftaran berhasil dikonfirmasi dan notifikasi terkirim!');
    }
}
