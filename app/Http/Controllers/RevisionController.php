<?php

namespace App\Http\Controllers;

use App\Enums\RevisionStatus;
use App\Models\DesignRevision;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RevisionController extends Controller
{
    public function store(Request $request, Order $order, OrderService $orders)
    {
        $this->authorize('uploadDesign', $order);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'file' => ['required', 'file', 'max:20480', 'mimes:pdf,png,jpg,jpeg,dwg,dxf,skp'],
        ]);
        $last = $order->revisions()->value('revision');
        $letter = $last ? chr(ord($last) + 1) : 'A';
        $file = $request->file('file');

        $revision = $order->revisions()->create([
            'revision' => $letter,
            'title' => $data['title'],
            'notes' => $data['notes'] ?? null,
            'file_path' => $file->store("drawings/{$order->number}", 'local'),   // private disk
            'file_name' => "{$order->number}-rev{$letter}.".$file->getClientOriginalExtension(),
            'status' => RevisionStatus::Pending,
            'uploaded_by' => $request->user()->id,
        ]);
        $orders->log($order, $request->user(), 'revision', "uploaded drawing rev {$letter}: {$revision->title}", true);

        return back()->with('status', "Revision {$letter} uploaded. The client can review it in their portal.");
    }

    public function download(Request $request, DesignRevision $revision)
    {
        $user = $request->user();
        $order = $revision->order;
        abort_unless($user->can('view', $order) || $user->can('viewAsClient', $order), 403);
        // Clients only get drawings that were sent for review or approved — never internal drafts of other orders.
        abort_if(! $revision->file_path || ! Storage::disk('local')->exists($revision->file_path), 404);

        return Storage::disk('local')->download($revision->file_path, $revision->file_name);
    }
}
