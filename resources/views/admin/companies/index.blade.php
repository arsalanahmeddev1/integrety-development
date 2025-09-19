@extends((Auth::user()->hasRole('Admin') ? 'layouts.admin.app' :  (Auth::user()->hasRole('Electrician') ? 'layouts.electrician.app' : 'layouts.user.app')))
@section('title', 'Companies Management')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fa fa-building"></i> Companies Management
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="info-box">
                            <div class="info-box-content">
                                <h4>Super Admin: Companies Management</h4>
                                <p><strong>Purpose:</strong> Full control of the platform - Manage registered electrical contractor companies.</p>
                                
                                <h5>Functionality (Coming Soon):</h5>
                                <ul>
                                    <li>View all registered electrical contractor companies</li>
                                    <li>Add new companies to the platform</li>
                                    <li>Edit company information and details</li>
                                    <li>Manage company status (active/inactive)</li>
                                    <li>View company subscription details</li>
                                    <li>Assign company admins and users</li>
                                    <li>Monitor company activity and usage</li>
                                    <li>Generate company reports and analytics</li>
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
