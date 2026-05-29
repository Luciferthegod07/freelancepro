<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Invoice;
use App\Models\Project;
use App\Models\Client;
use App\Models\User;
use App\Models\Notification;

use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | SHOW ALL INVOICES
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $invoices = Invoice::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('freelancer.invoices.index', compact('invoices'));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE FORM
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $projects = Project::where('user_id', auth()->id())
            ->where('status', 'completed')
            ->get();

        return view('freelancer.invoices.create', compact('projects'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE INVOICE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required',
            'amount' => 'required|numeric|min:1|max:500000',
            'status' => 'required|in:pending,paid',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $project = Project::where('user_id', auth()->id())
            ->findOrFail($request->project_id);

        $alreadyExists = Invoice::where('project_id', $project->id)->exists();

        if ($alreadyExists) {
            return back()->with('error', 'Invoice already exists for this project.');
        }

        $invoice = Invoice::create([
            'user_id' => auth()->id(),
            'client_id' => $project->client_id,
            'project_id' => $project->id,
            'invoice_number' => 'INV-' . now()->format('YmdHis') . '-' . $project->id,
            'amount' => $request->amount,
            'status' => $request->status,
            'due_date' => $request->due_date,
            'notes' => $request->notes,
        ]);

        $clientRecord = Client::find($project->client_id);

        if ($clientRecord) {

            $clientUser = User::where('email', $clientRecord->email)->first();

            if ($clientUser) {

                Notification::create([
                    'user_id' => $clientUser->id,
                    'title' => 'New Invoice',
                    'message' => 'A new invoice was created for project: ' . $project->title,
                    'type' => 'invoice_created',
                    'url' => '/client/invoices',
                ]);

            }
        }

        return redirect('/freelancer/invoices')
            ->with('success', 'Invoice created successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | DOWNLOAD PDF
    |--------------------------------------------------------------------------
    */

    public function download($id)
    {
        $invoice = Invoice::where('user_id', auth()->id())
            ->findOrFail($id);

        $project = Project::find($invoice->project_id);

        $clientRecord = Client::find($invoice->client_id);

        $clientUser = $clientRecord
            ? User::where('email', $clientRecord->email)->first()
            : null;

        $pdf = Pdf::loadView('pdf.invoice', [
            'invoice' => $invoice,
            'project' => $project,
            'client' => $clientRecord,
            'clientUser' => $clientUser,
            'freelancer' => auth()->user(),
        ]);

        return $pdf->download(
            'invoice-' . $invoice->invoice_number . '.pdf'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $invoice = Invoice::where('user_id', auth()->id())
            ->findOrFail($id);

        $invoice->delete();

        return back()->with('success', 'Invoice deleted successfully.');
    }
}