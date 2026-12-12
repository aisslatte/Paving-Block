<?php
namespace App\Http\Controllers;

use App\Models\{Notice, Order};

class NoticeController extends Controller
{
    public function index()
    {
        Order::notifyLate();
        $notices = Notice::where('user_id', auth()->id())->latest()->paginate(20);
        return view('notices.index', compact('notices'));
    }

    public function read(Notice $notice)
    {
        abort_unless($notice->user_id === auth()->id(), 403);
        $notice->update(['read_at' => now()]);
        return $notice->order_id ? redirect()->route('orders.show', $notice->order_id) : back();
    }

    public function readAll()
    {
        Notice::where('user_id', auth()->id())->whereNull('read_at')->update(['read_at' => now()]);
        return back();
    }
}
