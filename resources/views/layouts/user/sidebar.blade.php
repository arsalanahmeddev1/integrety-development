<aside class="main-sidebar" style="margin-top: 120px;">
    <section class="sidebar">
        <ul class="sidebar-menu">
            <li class="treeview">
                <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard') || request()->is('profile/*') ? 'active' : '' }}">
                    <i class="fa fa-tachometer" aria-hidden="true"></i> <span>Dashboard</span>
                </a>
            </li>
            
            {{-- Project Manager Navigation --}}
            <li class="treeview mt-2">
                <a href="{{ route('user.assigned-projects') }}" class="{{ request()->is('user/assigned-projects') || request()->is('user/assigned-projects/*') ? 'active' : '' }}">
                    <i class="fa fa-folder"></i> <span>Assigned Projects</span>
                </a>
            </li>

            <li class="treeview {{ (request()->is('submittal') || request()->is('submittal/*')) ? 'active' : '' }}" style="height: auto;">
                <a href="#" class="{{ (request()->is('submittal') || request()->is('submittal/*')) ? 'active' : '' }}">
                    <i class="fa fa-file-text"></i>
                    <span>Submittals</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu" style="display: {{ (request()->is('submittal') || request()->is('submittal/*')) ? 'block' : 'none' }};">
                    <li class="treeview mt-2">
                        <a href="{{ route('submittal.index') }}" class="{{ request()->is('submittal') && !request()->is('submittal/create') && !request()->is('submittal/*/edit') ? 'active' : '' }}">
                            <i class="fa fa-list"></i> <span>All Submittals</span>
                        </a>
                    </li>
                    <li class="treeview mt-2">
                        <a href="{{ route('submittal.index', ['status' => 'pending']) }}" class="{{ request()->get('status') == 'pending' ? 'active' : '' }}">
                            <i class="fa fa-hourglass-start"></i> <span>Pending</span>
                        </a>
                    </li>
                    <li class="treeview mt-2">
                        <a href="{{ route('submittal.index', ['status' => 'approved']) }}" class="{{ request()->get('status') == 'approved' ? 'active' : '' }}">
                            <i class="fa fa-check"></i> <span>Approved</span>
                        </a>
                    </li>
                    <li class="treeview mt-2">
                        <a href="{{ route('submittal.index', ['status' => 'revise_resubmit']) }}" class="{{ request()->get('status') == 'revise_resubmit' ? 'active' : '' }}">
                            <i class="fa fa-edit"></i> <span>Needs Revisions</span>
                        </a>
                    </li>
                    <li class="treeview mt-2">
                        <a href="{{ route('submittal.index', ['status' => 'sent']) }}" class="{{ request()->get('status') == 'sent' ? 'active' : '' }}">
                            <i class="fa fa-paper-plane"></i> <span>Sent to</span>
                        </a>
                    </li>
                    <li class="treeview mt-2">
                        <a href="{{ route('submittal.index', ['overdue' => true]) }}" class="{{ request()->get('overdue') == 'true' ? 'active' : '' }}">
                            <i class="fa fa-exclamation-triangle"></i> <span>Overdue</span>
                        </a>
                    </li>
                    <li class="treeview mt-2">
                        <a href="{{ route('submittal.create') }}" class="{{ request()->is('submittal/create') ? 'active' : '' }}">
                            <i class="fa fa-plus"></i> <span>Create Submittal</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="treeview mt-2">
                <a href="{{ route('user.notifications') }}" class="{{ request()->is('user/notifications') || request()->is('user/notifications/*') ? 'active' : '' }}">
                    <i class="fa fa-bell"></i> <span>Notifications</span>
                </a>
            </li>

            <li class="treeview mt-2">
                <a href="{{ route('user.profile') }}" class="{{ request()->is('user/profile') || request()->is('user/profile/*') ? 'active' : '' }}">
                    <i class="fa fa-user"></i> <span>Profile</span>
                </a>
            </li>
        </ul>
    </section>
</aside>
