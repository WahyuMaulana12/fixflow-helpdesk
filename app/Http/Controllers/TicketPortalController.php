<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Department;
use App\Models\Ticket;
use App\Models\TicketReply;
use Illuminate\Http\Request;

class TicketPortalController extends Controller
{
    public function index()
    {
        $departments = Department::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $recentTickets = Ticket::with(['department', 'category'])
            ->latest()
            ->take(5)
            ->get();

        return view('portal.index', compact('departments', 'categories', 'recentTickets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'requester_name'  => 'required|string|max:255',
            'requester_email' => 'nullable|email|max:255',
            'department_id'   => 'required|exists:departments,id',
            'category_id'     => 'required|exists:categories,id',
            'priority'        => 'required|in:low,medium,high,urgent',
            'subject'         => 'required|string|max:255',
            'description'     => 'required|string',
            'attachment'      => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')->store('ticket-attachments', 'public');
        }

        $ticket = Ticket::create($validated);

        return redirect()
            ->route('tickets.track', $ticket->ticket_number)
            ->with('success', "Tiket berhasil dibuat! Simpan nomor tiket Anda: {$ticket->ticket_number}");
    }

    public function search(Request $request)
    {
        $request->validate([
            'ticket_number' => 'required|string',
        ]);

        $ticketNumber = strtoupper(trim($request->ticket_number));
        $ticket = Ticket::where('ticket_number', $ticketNumber)->first();

        if (!$ticket) {
            return back()->with('error', "Nomor tiket '{$ticketNumber}' tidak ditemukan. Pastikan formatnya benar (contoh: HD-2026-001).");
        }

        return redirect()->route('tickets.track', $ticket->ticket_number);
    }

    public function track(string $ticketNumber)
    {
        $ticket = Ticket::with(['department', 'category', 'assignee', 'replies' => function ($q) {
            $q->orderBy('created_at', 'asc');
        }])->where('ticket_number', strtoupper($ticketNumber))->firstOrFail();

        return view('portal.track', compact('ticket'));
    }

    public function reply(Request $request, string $ticketNumber)
    {
        $ticket = Ticket::where('ticket_number', strtoupper($ticketNumber))->firstOrFail();

        $validated = $request->validate([
            'message' => 'required|string',
        ]);

        TicketReply::create([
            'ticket_id'   => $ticket->id,
            'sender_type' => 'requester',
            'sender_name' => $ticket->requester_name,
            'message'     => $validated['message'],
        ]);

        return back()->with('success', 'Balasan Anda berhasil dikirim ke Tim IT.');
    }
}
