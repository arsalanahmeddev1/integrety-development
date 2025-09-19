@extends((Auth::user()->hasRole('Admin') ? 'layouts.admin.app' :  (Auth::user()->hasRole('Electrician') ? 'layouts.electrician.app' : 'layouts.user.app')))
@section('title', 'Company Profile')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fa fa-building"></i> Company Profile
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="info-box">
                            <div class="info-box-content">
                                <h4>Company Admin: Company Profile</h4>
                                <p><strong>Purpose:</strong> Manage contractor information, license, logo, and company details.</p>
                                
                                <h5>Functionality (Coming Soon):</h5>
                                <ul>
                                    <li>Update company information and contact details</li>
                                    <li>Upload and manage company logo</li>
                                    <li>Manage contractor license information</li>
                                    <li>Set company preferences and settings</li>
                                    <li>Manage company branding and appearance</li>
                                    <li>Update billing and payment information</li>
                                    <li>Manage company documents and certificates</li>
                                    <li>View company activity and statistics</li>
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
