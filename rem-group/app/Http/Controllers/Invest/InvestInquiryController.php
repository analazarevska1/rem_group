<?php

namespace App\Http\Controllers\Invest;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Inquiry;
use Illuminate\Http\Request;

class InvestInquiryController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['status', 'service', 'search']);

        $inquiries = Inquiry::filter($filters)
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $services  = Inquiry::distinct()->orderBy('service')->pluck('service');
        $newCount  = Inquiry::where('status', 'new')->count();

        return view('invest.admin.inquiries.index', compact('inquiries', 'filters', 'services', 'newCount'));
    }

    public function show(Inquiry $inquiry)
    {
        return view('invest.admin.inquiries.show', compact('inquiry'));
    }

    public function update(Request $request, Inquiry $inquiry)
    {
        $request->validate([
            'status' => ['required', 'in:new,contacted,closed'],
            'notes'  => ['nullable', 'string', 'max:4000'],
        ]);

        $before = $inquiry->only(['status', 'notes']);

        $inquiry->update([
            'status' => $request->status,
            'notes'  => $request->notes,
        ]);

        AuditLog::record('update_inquiry', 'Inquiry', $inquiry->id, [
            'before' => $before,
            'after'  => ['status' => $request->status],
        ]);

        return redirect()
            ->route('invest.admin.inquiries.show', ['locale' => app()->getLocale(), 'inquiry' => $inquiry->id])
            ->with('success', __('invest.admin.inquiry_updated'));
    }

    public function export(Request $request)
    {
        $filters   = $request->only(['status', 'service', 'search']);
        $inquiries = Inquiry::filter($filters)->latest()->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="inquiries-' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($inquiries) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM for Excel
            fputcsv($handle, ['ID', 'Name', 'Email', 'Phone', 'Service', 'Property', 'Status', 'Date', 'Message']);
            foreach ($inquiries as $inq) {
                fputcsv($handle, [
                    $inq->id,
                    $inq->name,
                    $inq->email,
                    $inq->phone ?? '',
                    $inq->service,
                    $inq->property ?? '',
                    $inq->status,
                    $inq->created_at->format('d.m.Y H:i'),
                    $inq->message,
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
