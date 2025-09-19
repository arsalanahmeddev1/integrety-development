@extends((Auth::user()->hasRole('Admin') ? 'layouts.admin.app' :  (Auth::user()->hasRole('Electrician') ? 'layouts.electrician.app' : 'layouts.user.app')))
@section('title', 'Profile Management')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fa fa-user"></i> Profile Management
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="info-box">
                            <div class="info-box-content">
                                <h4>Project Manager: Profile Management</h4>
                                <p><strong>Purpose:</strong> Manage basic contact info and role information.</p>
                                
                                <h5>Functionality (Coming Soon):</h5>
                                <ul>
                                    <li>Update personal contact information</li>
                                    <li>Change password and security settings</li>
                                    <li>Upload profile picture</li>
                                    <li>Manage notification preferences</li>
                                    <li>View activity history and logs</li>
                                    <li>Update role and skill information</li>
                                    <li>Manage privacy settings</li>
                                    <li>Export personal data</li>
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
