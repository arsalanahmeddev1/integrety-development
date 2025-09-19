@extends((Auth::user()->hasRole('Admin') ? 'layouts.admin.app' :  (Auth::user()->hasRole('Electrician') ? 'layouts.electrician.app' : 'layouts.user.app')))
@section('title', 'Super Admin Profile')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fa fa-user"></i> Super Admin Profile
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="info-box">
                            <div class="info-box-content">
                                <h4>Super Admin: Profile Management</h4>
                                <p><strong>Purpose:</strong> Manage super admin's own account and security settings.</p>
                                
                                <h5>Functionality (Coming Soon):</h5>
                                <ul>
                                    <li>Update personal information and contact details</li>
                                    <li>Change password and security settings</li>
                                    <li>Manage two-factor authentication</li>
                                    <li>View login history and security logs</li>
                                    <li>Configure email and notification preferences</li>
                                    <li>Manage API keys and access tokens</li>
                                    <li>Export account data and activity logs</li>
                                    <li>Delete or deactivate account</li>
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
