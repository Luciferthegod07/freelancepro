<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ProjectMilestoneController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AIController;

use App\Http\Controllers\Freelancer\ClientController;
use App\Http\Controllers\Freelancer\ProjectController;
use App\Http\Controllers\Freelancer\InvoiceController;
use App\Http\Controllers\Freelancer\PortfolioController as FreelancerPortfolioController;
use App\Http\Controllers\Freelancer\WorkRequestController as FreelancerWorkRequestController;
use App\Http\Controllers\Freelancer\ProfileController as FreelancerProfileController;

use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\Client\WorkRequestController as ClientWorkRequestController;
use App\Http\Controllers\Client\ReviewController as ClientReviewController;
use App\Http\Controllers\Admin\UserManagementController;

use App\Models\User;
use App\Models\Client;
use App\Models\Project;
use App\Models\Invoice;
use App\Models\WorkRequest;
use App\Models\Notification;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $role = auth()->user()->role;

    if ($role === 'admin') {
        return redirect('/admin/dashboard');
    }

    if ($role === 'freelancer') {
        return redirect('/freelancer/dashboard');
    }

    if ($role === 'client') {
        return redirect('/client/dashboard');
    }

    return redirect('/');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/complaints', [ComplaintController::class, 'index']);
    Route::get('/complaints/create', [ComplaintController::class, 'create']);
    Route::post('/complaints/store', [ComplaintController::class, 'store']);

    Route::get('/activity', [ActivityLogController::class, 'index']);
Route::post('/ai/enhance', [AIController::class, 'enhance']);
Route::post('/ai/proposal', [AIController::class, 'proposal']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/chat', [ChatController::class, 'index']);
    Route::get('/chat/start/{freelancerId}', [ChatController::class, 'start']);
    Route::get('/chat/{id}', [ChatController::class, 'show']);
    Route::post('/chat/{id}/send', [ChatController::class, 'send']);

    Route::get('/projects/{project}/milestones', [ProjectMilestoneController::class, 'index']);
    Route::post('/projects/{project}/milestones/store', [ProjectMilestoneController::class, 'store']);
    Route::post('/milestones/{id}/start', [ProjectMilestoneController::class, 'start']);
    Route::post('/milestones/{id}/submit', [ProjectMilestoneController::class, 'submit']);
    Route::post('/milestones/{id}/approve', [ProjectMilestoneController::class, 'approve']);
    Route::post('/milestones/{id}/paid', [ProjectMilestoneController::class, 'markPaid']);

    Route::post('/notifications/{id}/read', function ($id) {
        $notification = Notification::where('user_id', auth()->id())
            ->findOrFail($id);

        $notification->update([
            'is_read' => true,
        ]);

        if ($notification->url) {
            return redirect($notification->url);
        }

        return back();
    });

});

require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/complaints', [ComplaintController::class, 'adminIndex']);
    Route::get('/admin/complaints/{id}', [ComplaintController::class, 'adminShow']);
    Route::post('/admin/complaints/{id}/update', [ComplaintController::class, 'adminUpdate']);

    Route::get('/admin/activity', [ActivityLogController::class, 'adminIndex']);

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'totalRevenue' => Invoice::where('status', 'paid')->sum('amount'),
            'activeProjects' => Project::where('status', 'ongoing')->count(),

            'totalFreelancers' => User::where('role', 'freelancer')->count(),
            'totalClients' => User::where('role', 'client')->count(),

            'activeFreelancers' => User::where('role', 'freelancer')
                ->where('status', 'active')
                ->count(),

            'offlineFreelancers' => User::where('role', 'freelancer')
                ->where('status', 'offline')
                ->count(),

            'completedProjects' => Project::where('status', 'completed')->count(),

            'openRequests' => WorkRequest::where('status', 'open')->count(),
            'assignedRequests' => WorkRequest::where('status', 'assigned')->count(),

            'pendingInvoices' => Invoice::where('status', 'pending')->count(),

            'recentUsers' => User::latest()->take(5)->get(),
            'recentProjects' => Project::latest()->take(5)->get(),
        ]);
    });

    Route::get('/admin/users', [UserManagementController::class, 'index']);
    Route::post('/admin/users/{id}/role', [UserManagementController::class, 'updateRole']);
    Route::post('/admin/users/{id}/status', [UserManagementController::class, 'updateStatus']);

});

/*
|--------------------------------------------------------------------------
| FREELANCER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:freelancer'])->group(function () {

    Route::get('/freelancer/dashboard', function () {
        $userId = auth()->id();

        return view('freelancer.dashboard', [
            'totalClients' => Client::where('user_id', $userId)->count(),

            'activeProjects' => Project::where('user_id', $userId)
                ->where('status', 'ongoing')
                ->count(),

            'completedProjectsCount' => Project::where('user_id', $userId)
                ->where('status', 'completed')
                ->count(),

            'pendingPayments' => Invoice::where('user_id', $userId)
                ->where('status', 'pending')
                ->sum('amount'),

            'clients' => Client::where('user_id', $userId)
                ->latest()
                ->take(5)
                ->get(),

            'completedProjects' => Project::where('user_id', $userId)
                ->where('status', 'completed')
                ->latest()
                ->take(5)
                ->get(),

            'invoices' => Invoice::where('user_id', $userId)
                ->latest()
                ->take(5)
                ->get(),
        ]);
    });

    Route::post('/freelancer/status/update', function (Request $request) {
        $request->validate([
            'status' => 'required|in:active,offline,busy',
        ]);

        auth()->user()->update([
            'status' => $request->status,
        ]);

        return back();
    });

    Route::get('/freelancer/hired-clients', function () {
        $projects = Project::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('freelancer.hired-clients', compact('projects'));
    });

    Route::get('/freelancer/clients', [ClientController::class, 'index']);
    Route::get('/freelancer/clients/create', [ClientController::class, 'create']);
    Route::post('/freelancer/clients/store', [ClientController::class, 'store']);
    Route::get('/freelancer/clients/{id}/edit', [ClientController::class, 'edit']);
    Route::post('/freelancer/clients/{id}/update', [ClientController::class, 'update']);
    Route::post('/freelancer/clients/{id}/delete', [ClientController::class, 'destroy']);

    Route::get('/freelancer/projects', [ProjectController::class, 'index']);
    Route::get('/freelancer/projects/create', [ProjectController::class, 'create']);
    Route::post('/freelancer/projects/store', [ProjectController::class, 'store']);
    Route::get('/freelancer/projects/{id}/edit', [ProjectController::class, 'edit']);
    Route::post('/freelancer/projects/{id}/update', [ProjectController::class, 'update']);
    Route::post('/freelancer/projects/{id}/delete', [ProjectController::class, 'destroy']);

    Route::get('/freelancer/invoices', [InvoiceController::class, 'index']);
    Route::get('/freelancer/invoices/create', [InvoiceController::class, 'create']);
    Route::post('/freelancer/invoices/store', [InvoiceController::class, 'store']);
    Route::get('/freelancer/invoices/{id}/download', [InvoiceController::class, 'download']);
    Route::post('/freelancer/invoices/{id}/delete', [InvoiceController::class, 'destroy']);

    Route::get('/freelancer/requests', [FreelancerWorkRequestController::class, 'index']);
    Route::get('/freelancer/requests/{id}', [FreelancerWorkRequestController::class, 'show']);
    Route::post('/freelancer/requests/{id}/apply', [FreelancerWorkRequestController::class, 'apply']);

    Route::get('/freelancer/profile', [FreelancerProfileController::class, 'edit']);
    Route::post('/freelancer/profile/update', [FreelancerProfileController::class, 'update']);

    Route::post('/freelancer/portfolio/store', [FreelancerPortfolioController::class, 'store']);
    Route::post('/freelancer/portfolio/{id}/delete', [FreelancerPortfolioController::class, 'destroy']);

    Route::get('/freelancer/notifications', function () {
        $notifications = Notification::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('notifications.index', compact('notifications'));
    });

});

/*
|--------------------------------------------------------------------------
| CLIENT
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:client'])->group(function () {

    Route::get('/client/dashboard', function () {
        $clientRecord = Client::where('email', auth()->user()->email)->first();

        return view('client.dashboard', [
            'pendingProjects' => $clientRecord
                ? Project::where('client_id', $clientRecord->id)->where('status', 'pending')->count()
                : 0,

            'ongoingProjects' => $clientRecord
                ? Project::where('client_id', $clientRecord->id)->where('status', 'ongoing')->count()
                : 0,

            'completedProjects' => $clientRecord
                ? Project::where('client_id', $clientRecord->id)->where('status', 'completed')->count()
                : 0,
        ]);
    });

    Route::get('/client/projects', function () {
        return view('client.projects.index');
    });

    Route::get('/client/hired-freelancers', function () {
        $clientRecord = Client::where('email', auth()->user()->email)->first();

        $projects = $clientRecord
            ? Project::where('client_id', $clientRecord->id)->latest()->get()
            : collect();

        return view('client.hired-freelancers', compact('projects'));
    });

    Route::get('/client/invoices', function () {
        $clientRecord = Client::where('email', auth()->user()->email)
            ->first();

        $invoices = $clientRecord
            ? Invoice::where('client_id', $clientRecord->id)
                ->latest()
                ->get()
            : collect();

        return view('client.invoices.index', compact('invoices'));
    });

    Route::get('/client/invoices/{id}/download', function ($id) {
        $clientRecord = Client::where('email', auth()->user()->email)
            ->firstOrFail();

        $invoice = Invoice::where('client_id', $clientRecord->id)
            ->findOrFail($id);

        $project = Project::find($invoice->project_id);

        $freelancer = User::find($invoice->user_id);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', [
            'invoice' => $invoice,
            'project' => $project,
            'client' => $clientRecord,
            'clientUser' => auth()->user(),
            'freelancer' => $freelancer,
        ]);

        return $pdf->download(
            'invoice-' . $invoice->invoice_number . '.pdf'
        );
    });

    Route::post('/client/invoices/{id}/paid', function ($id) {
        $clientRecord = Client::where('email', auth()->user()->email)
            ->firstOrFail();

        $invoice = Invoice::where('client_id', $clientRecord->id)
            ->findOrFail($id);

        $invoice->update([
            'status' => 'paid',
        ]);

        Notification::create([
            'user_id' => $invoice->user_id,
            'title' => 'Invoice Paid',
            'message' => 'Invoice ' . $invoice->invoice_number . ' was marked as paid.',
            'type' => 'invoice_paid',
            'url' => '/freelancer/invoices',
        ]);

        return back()->with('success', 'Invoice marked as paid.');
    });

    Route::get('/client/freelancers', function (Request $request) {
        $query = User::where('role', 'freelancer');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('skills', 'like', "%{$search}%")
                    ->orWhere('freelancer_category', 'like', "%{$search}%")
                    ->orWhere('service_title', 'like', "%{$search}%")
                    ->orWhere('service_description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('freelancer_category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->sort === 'rating') {
            $query->orderByDesc('average_rating');
        } elseif ($request->sort === 'low_price') {
            $query->orderBy('starting_price');
        } elseif ($request->sort === 'high_price') {
            $query->orderByDesc('starting_price');
        } elseif ($request->sort === 'newest') {
            $query->latest();
        } elseif ($request->sort === 'active_first') {
            $query->orderByRaw("
                CASE
                    WHEN status = 'active' THEN 1
                    WHEN status = 'busy' THEN 2
                    ELSE 3
                END
            ");
        } else {
            $query->latest();
        }

        $freelancers = $query->get();

        return view('client.freelancers.index', compact('freelancers'));
    });

    Route::get('/client/freelancers/{id}', function ($id) {
        $freelancer = User::where('role', 'freelancer')
            ->findOrFail($id);

        $reviews = \App\Models\Review::where('freelancer_user_id', $freelancer->id)
            ->latest()
            ->get();

        $isSaved = DB::table('saved_freelancers')
            ->where('client_user_id', auth()->id())
            ->where('freelancer_user_id', $freelancer->id)
            ->exists();

        return view('client.freelancers.show', compact(
            'freelancer',
            'reviews',
            'isSaved'
        ));
    });

    Route::get('/client/saved-freelancers', function () {
        $savedFreelancerIds = DB::table('saved_freelancers')
            ->where('client_user_id', auth()->id())
            ->pluck('freelancer_user_id');

        $freelancers = User::whereIn('id', $savedFreelancerIds)
            ->where('role', 'freelancer')
            ->latest()
            ->get();

        return view('client.freelancers.saved', compact('freelancers'));
    });

    Route::post('/client/freelancers/{id}/save', function ($id) {
        $freelancer = User::where('role', 'freelancer')
            ->findOrFail($id);

        $alreadySaved = DB::table('saved_freelancers')
            ->where('client_user_id', auth()->id())
            ->where('freelancer_user_id', $freelancer->id)
            ->exists();

        if (!$alreadySaved) {
            DB::table('saved_freelancers')->insert([
                'client_user_id' => auth()->id(),
                'freelancer_user_id' => $freelancer->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', 'Freelancer saved successfully.');
    });

    Route::post('/client/freelancers/{id}/unsave', function ($id) {
        DB::table('saved_freelancers')
            ->where('client_user_id', auth()->id())
            ->where('freelancer_user_id', $id)
            ->delete();

        return back()->with('success', 'Freelancer removed from saved list.');
    });

    Route::get('/client/notifications', function () {
        $notifications = Notification::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('notifications.index', compact('notifications'));
    });

    Route::get('/client/requests', [ClientWorkRequestController::class, 'index']);
    Route::get('/client/requests/create', [ClientWorkRequestController::class, 'create']);
    Route::post('/client/requests/store', [ClientWorkRequestController::class, 'store']);
    Route::get('/client/requests/{id}', [ClientWorkRequestController::class, 'show']);

    Route::post('/client/applications/{id}/approve', [ClientWorkRequestController::class, 'approve']);
    Route::post('/client/applications/{id}/decline', [ClientWorkRequestController::class, 'decline']);

    Route::post('/client/projects/{id}/review', [ClientReviewController::class, 'store']);

});