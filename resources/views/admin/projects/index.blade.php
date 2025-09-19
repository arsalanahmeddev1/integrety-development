@extends((Auth::user()->hasRole('Admin') ? 'layouts.admin.app' :  (Auth::user()->hasRole('Electrician') ? 'layouts.electrician.app' : 'layouts.user.app')))
@section('title', $page_title)
@section('content')
<input type="hidden" id="page_url" value="{{ route('projects.index') }}">
<section class="content-header">
    <div class="content-header-left">
        <h1>Project Listings</h1>
    </div>
    @can('projects-create')
    <div class="content-header-right">
        <a href="{{ route('projects.create') }}" class="btn btn-primary btn-sm">Add New Project</a>
    </div>
    @endcan
</section>
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fa fa-folder"></i> Global Projects Management
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="info-box">
                            <div class="info-box-content">
                                <h4>Super Admin: Projects (Global)</h4>
                                <p><strong>Purpose:</strong> View all projects across all companies with full administrative control.</p>
                                
                                <h5>Functionality (Coming Soon):</h5>
                                <ul>
                                    <li>View all projects from all companies</li>
                                    <li>Filter projects by company, status, or date</li>
                                    <li>Monitor project progress and milestones</li>
                                    <li>View project details and documentation</li>
                                    <li>Track project performance metrics</li>
                                    <li>Generate global project reports</li>
                                    <li>Manage project categories and types</li>
                                    <li>Export project data and analytics</li>
                                </ul>
                                
                                <div class="alert alert-info">
                                    <i class="fa fa-info-circle"></i>
                                    <strong>Note:</strong> This section will be fully functional when you request the implementation. Currently showing the planned structure and features.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection