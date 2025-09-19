@extends((Auth::user()->hasRole('Admin') ? 'layouts.admin.app' :  (Auth::user()->hasRole('Electrician') ? 'layouts.electrician.app' : 'layouts.user.app')))
@section('title', 'Projects Management')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fa fa-folder"></i> Projects Management
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="info-box">
                            <div class="info-box-content">
                                <h4>Company Admin: Projects Management</h4>
                                <p><strong>Purpose:</strong> For electrical contracting companies to manage their own projects and teams.</p>
                                
                                <h5>Functionality (Coming Soon):</h5>
                                <ul>
                                    <li>Create & edit projects for your company</li>
                                    <li>Upload specifications & drawings</li>
                                    <li>Assign team members to projects</li>
                                    <li>Track project progress and milestones</li>
                                    <li>Manage project documentation</li>
                                    <li>Set project deadlines and priorities</li>
                                    <li>Generate project reports</li>
                                    <li>Monitor team performance</li>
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
