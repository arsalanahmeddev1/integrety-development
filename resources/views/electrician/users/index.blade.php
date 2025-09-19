@extends((Auth::user()->hasRole('Admin') ? 'layouts.admin.app' :  (Auth::user()->hasRole('Electrician') ? 'layouts.electrician.app' : 'layouts.user.app')))
@section('title', 'Users Management')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fa fa-users"></i> Users Management
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="info-box">
                            <div class="info-box-content">
                                <h4>Company Admin: Users Management</h4>
                                <p><strong>Purpose:</strong> Add electricians, foremen, PMs to projects and manage team members.</p>
                                
                                <h5>Functionality (Coming Soon):</h5>
                                <ul>
                                    <li>Add electricians, foremen, and project managers</li>
                                    <li>Assign team members to specific projects</li>
                                    <li>Manage user roles and permissions</li>
                                    <li>Edit user profiles and information</li>
                                    <li>Track user activity and performance</li>
                                    <li>Send invitations to new team members</li>
                                    <li>Manage user access and security</li>
                                    <li>Generate team reports and analytics</li>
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
