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
                        <div class="{{-- info-box --}}">
                            <div class="info-box-content">
                                <h4>Super Admin: Users Management</h4>
                                <p><strong>Purpose:</strong> Manage company admins & users, assign roles across all companies.</p>
                                
                                <h5>Functionality (Coming Soon):</h5>
                                <ul>
                                    <li>View all users across all companies</li>
                                    <li>Create new company admins and users</li>
                                    <li>Assign roles and permissions to users</li>
                                    <li>Edit user profiles and information</li>
                                    <li>Manage user access and permissions</li>
                                    <li>View user activity and login history</li>
                                    <li>Reset user passwords and security settings</li>
                                    <li>Suspend or activate user accounts</li>
                                    <li>Generate user reports and analytics</li>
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
