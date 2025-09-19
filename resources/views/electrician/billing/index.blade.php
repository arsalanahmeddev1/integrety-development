@extends((Auth::user()->hasRole('Admin') ? 'layouts.admin.app' :  (Auth::user()->hasRole('Electrician') ? 'layouts.electrician.app' : 'layouts.user.app')))
@section('title', 'Billing Management')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fa fa-credit-card"></i> Billing Management
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="info-box">
                            <div class="info-box-content">
                                <h4>Company Admin: Billing Management</h4>
                                <p><strong>Purpose:</strong> Manage company subscription and payments.</p>
                                
                                <h5>Functionality (Coming Soon):</h5>
                                <ul>
                                    <li>View current subscription plan and details</li>
                                    <li>Manage payment methods and billing information</li>
                                    <li>View billing history and invoices</li>
                                    <li>Upgrade or downgrade subscription plans</li>
                                    <li>Set up automatic payments</li>
                                    <li>Download invoices and receipts</li>
                                    <li>Track usage and billing metrics</li>
                                    <li>Contact support for billing issues</li>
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
