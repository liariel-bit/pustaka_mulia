<?php

namespace App\Http\Controllers;

use App\Models\BookRequest;
use App\Models\User;
use App\Notifications\Pemberitahuan;
use Illuminate\Http\Request;

class BookRequestController extends Controller
{
    public function index()
    {
        $requests = BookRequest::where('user_id', auth()->id())->latest()->get();

        return view('requests.index', compact('requests'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'  => ['required', 'string', 'max:255'],
            'author' => ['nullable', 'string', 'max:255'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        BookRequest::create($data + ['user_id' => auth()->id()]);

        User::kabariAdmin(new Pemberitahuan(
            'Request buku baru',
            auth()->user()->name." meminta buku {$data['title']}.",
            route('admin.requests.index', [], false),
        ));

        return back()->with('success', 'Request buku terkirim.');
    }

    public function adminIndex()
    {
        $requests = BookRequest::with('user')->latest()->paginate(10);

        return view('admin.requests', compact('requests'));
    }

    public function update(Request $request, BookRequest $bookRequest)
    {
        $data = $request->validate(['status' => ['required', 'in:disetujui,ditolak']]);

        if ($bookRequest->status !== 'menunggu') {
            return back()->with('error', 'Request ini sudah diproses.');
        }

        $bookRequest->update($data);

        $bookRequest->user->notify(new Pemberitahuan(
            'Request buku '.$data['status'],
            "Request {$bookRequest->title} {$data['status']} oleh admin.",
            route('requests.index', [], false),
        ));

        return back()->with('success', 'Request '.$data['status'].'.');
    }
}
