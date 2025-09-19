@extends((Auth::user()->hasRole('Admin') ? 'layouts.admin.app' :  (Auth::user()->hasRole('Electrician') ? 'layouts.electrician.app' : 'layouts.user.app')))
@section('title', 'Notifications')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fa fa-bell"></i> Notifications
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="info-box">
                            <div class="info-box-content">
                                <h4>Project Manager: Notifications</h4>
                                <p><strong>Purpose:</strong> Manage task reminders, overdue alerts, and project notifications.</p>
                                
                                <h5>Functionality (Coming Soon):</h5>
                                <ul>
                                    <li>View all notifications and alerts</li>
                                    <li>Set up task reminders and deadlines</li>
                                    <li>Configure notification preferences</li>
                                    <li>Manage overdue project alerts</li>
                                    <li>Receive submittal status updates</li>
                                    <li>Get team communication notifications</li>
                                    <li>Export notification history</li>
                                    <li>Mark notifications as read/unread</li>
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
