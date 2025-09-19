@extends((Auth::user()->hasRole('Admin') ? 'layouts.admin.app' :  (Auth::user()->hasRole('Electrician') ? 'layouts.electrician.app' : 'layouts.user.app')))
@section('title', 'System Notifications')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fa fa-bell"></i> System Notifications
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="info-box">
                            <div class="info-box-content">
                                <h4>Super Admin: System Notifications</h4>
                                <p><strong>Purpose:</strong> Manage system alerts including approvals, overdue items, and billing reminders.</p>
                                
                                <h5>Functionality (Coming Soon):</h5>
                                <ul>
                                    <li>View all system notifications and alerts</li>
                                    <li>Manage notification templates and settings</li>
                                    <li>Send system-wide announcements</li>
                                    <li>Configure automated alerts and reminders</li>
                                    <li>Track notification delivery and read status</li>
                                    <li>Manage approval workflows and notifications</li>
                                    <li>Set up billing reminder schedules</li>
                                    <li>Generate notification reports and analytics</li>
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
