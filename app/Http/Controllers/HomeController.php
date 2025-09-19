<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; 
use App\Models\MemberDirectory;
use App\Models\DocumentRepository;
use App\Models\Project;
use App\Models\JobPost;
use App\Models\Bid;
use App\Models\ContactUs;
use App\Models\Contact;
use App\Models\ClientContact;
use App\Models\news_letter;
use App\Models\Submittal;
use App\Models\Specification;
use Google\Service\CivicInfo\Resource\Elections;
use Illuminate\Support\Facades\Session;
class HomeController extends Controller
{
    /** 
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if (Auth::check() && Auth::user()->hasRole('Admin')) {
            // Super Admin dashboard
            $page_title = 'Super Admin Dashboard';
            $total_users = User::where('id', '!=', 1)->count(); 
            $total_jobpost = JobPost::where('status', 1)->count(); 
            $total_bids = Bid::count();
            $pending_bids = Bid::where('status', 'pending')->count();
            $accepted_bids = Bid::where('status', 'accepted')->count(); 
            $rejected_bids = Bid::where('status', 'rejected')->count();
            $total_contactus = ContactUs::where('status', 1)->count();
            $total_subscriber = news_letter::where('status', 1)->count();
            
            // Super Admin specific data
            $totalCompanies = User::whereHas('roles', function($q) {
                $q->where('name', 'Electrician');
            })->count();
            $totalUsers = User::count();
            $totalProjects = Project::count();
            $totalRevenue = 0; // Placeholder for revenue calculation
            $systemAlerts = 0; // Placeholder for system alerts
            
            // Submittal data
            $totalSubmittals = Submittal::count();
            $pendingSubmittals = Submittal::where('status', 'pending')->count();
            $approvedSubmittals = Submittal::where('status', 'approved')->count();
            $needsRevisions = Submittal::where('status', 'revise_resubmit')->count();
            $sentSubmittals = Submittal::where('status', 'sent')->count();
            $overdueSubmittals = Submittal::where('remind_at', '<', now())->where('status', '!=', 'approved')->count();
            $totalSpecifications = Specification::count();
            
            return view('admin.dashboard.dashboard', compact('page_title', 'total_users','total_jobpost', 'total_contactus','total_subscriber','total_bids','pending_bids','accepted_bids','rejected_bids', 'totalSubmittals', 'pendingSubmittals', 'approvedSubmittals', 'needsRevisions', 'sentSubmittals', 'overdueSubmittals', 'totalProjects', 'totalSpecifications', 'totalCompanies', 'totalUsers', 'totalRevenue', 'systemAlerts'));
  
        } elseif (Auth::check() && Auth::user()->hasRole('Electrician')) {
            // Company Admin dashboard
            $page_title = 'Company Admin Dashboard';
            $user = Auth::user();
            
            // Company Admin specific data
            $companyProjects = Project::where('created_by', $user->id)->count();
            $teamMembers = User::where('created_by', $user->id)->count();
            $billingStatus = 'Active'; // Placeholder for billing status
            
            // Submittal data for electrician
            $totalSubmittals = Submittal::where('created_by', $user->id)->count();
            $pendingSubmittals = Submittal::where('created_by', $user->id)->where('status', 'pending')->count();
            $approvedSubmittals = Submittal::where('created_by', $user->id)->where('status', 'approved')->count();
            $needsRevisions = Submittal::where('created_by', $user->id)->where('status', 'revise_resubmit')->count();
            $sentSubmittals = Submittal::where('created_by', $user->id)->where('status', 'sent')->count();
            $overdueSubmittals = Submittal::where('created_by', $user->id)->where('remind_at', '<', now())->where('status', '!=', 'approved')->count();
            $totalSpecifications = Specification::count();
            
            return view('website.electrician-dashboard.dashboard', compact('page_title', 'totalSubmittals', 'pendingSubmittals', 'approvedSubmittals', 'needsRevisions', 'sentSubmittals', 'overdueSubmittals', 'totalSpecifications', 'companyProjects', 'teamMembers', 'billingStatus'));
       
        } elseif (Auth::check() && Auth::user()->hasRole('User')) {
            // Project Manager dashboard
            $page_title = 'Project Manager Dashboard';
            $user = Auth::user();
            $totalJobPosts = $user->jobPosts()->count();
            $activeJobPosts = $user->jobPosts()->where('status', 1)->count();
            $inactiveJobPosts = $user->jobPosts()->where('status', 0)->count();
            $totalBids = $user->receivedBids()->count();
            $pendingBids = $user->receivedBids()->where('status', 'pending')->count();
            $acceptedBids = $user->receivedBids()->where('status', 'accepted')->count();
            $rejectedBids = $user->receivedBids()->where('status', 'rejected')->count();
            $recentJobPosts = $user->jobPosts()->latest()->take(5)->get();
            $recentBids = $user->receivedBids()->with(['jobPost', 'electrician'])->latest()->take(5)->get();
            
            // Project Manager specific data
            $assignedProjects = Project::where('assigned_to', $user->id)->count();
            $notifications = 0; // Placeholder for notifications count
            
            // Submittal data for user
            $totalSubmittals = Submittal::where('created_by', $user->id)->count();
            $pendingSubmittals = Submittal::where('created_by', $user->id)->where('status', 'pending')->count();
            $approvedSubmittals = Submittal::where('created_by', $user->id)->where('status', 'approved')->count();
            $needsRevisions = Submittal::where('created_by', $user->id)->where('status', 'revise_resubmit')->count();
            $sentSubmittals = Submittal::where('created_by', $user->id)->where('status', 'sent')->count();
            $overdueSubmittals = Submittal::where('created_by', $user->id)->where('remind_at', '<', now())->where('status', '!=', 'approved')->count();
            $totalProjects = Project::count();
            $totalSpecifications = Specification::count();
            
            return view('website.user-dashboard.dashboard', compact('page_title', 'totalJobPosts', 'activeJobPosts', 'inactiveJobPosts', 'totalBids', 'pendingBids', 'acceptedBids', 'rejectedBids', 'recentJobPosts', 'recentBids', 'totalSubmittals', 'pendingSubmittals', 'approvedSubmittals', 'needsRevisions', 'sentSubmittals', 'overdueSubmittals', 'totalProjects', 'totalSpecifications', 'assignedProjects', 'notifications')); 
        } else {
            return redirect()->route('index');
        }
    }
}
