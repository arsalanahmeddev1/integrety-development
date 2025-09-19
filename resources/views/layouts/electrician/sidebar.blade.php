<style>
    .treeview-menu {
    display: none;
}

.treeview.active .treeview-menu {
    display: block;
}
</style>
<aside class="main-sidebar" style="margin-top: 120px;">
    <section class="sidebar">
        <ul class="sidebar-menu">
            <li class="treeview mt-2">
                <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard') || request()->is('profile/*') ? 'active' : '' }}">
                    <i class="fa fa-tachometer" aria-hidden="true"></i> <span>Dashboard</span>
                </a>
            </li>
            
            {{-- Company Admin Navigation --}}
            <li class="treeview mt-2">
                <a href="{{ route('electrician.projects') }}" class="{{ request()->is('electrician/projects') || request()->is('electrician/projects/*') ? 'active' : '' }}">
                    <i class="fa fa-folder"></i> <span>Projects</span>
                </a>
            </li>

            <li class="treeview mt-2">
                <a href="{{ route('electrician.company-profile') }}" class="{{ request()->is('electrician/company-profile') || request()->is('electrician/company-profile/*') ? 'active' : '' }}">
                    <i class="fa fa-building"></i> <span>Company Profile</span>
                </a>
            </li>

            <li class="treeview mt-2">
                <a href="{{ route('electrician.users') }}" class="{{ request()->is('electrician/users') || request()->is('electrician/users/*') ? 'active' : '' }}">
                    <i class="fa fa-users"></i> <span>Users</span>
                </a>
            </li>

            <li class="treeview mt-2">
                <a href="{{ route('electrician.billing') }}" class="{{ request()->is('electrician/billing') || request()->is('electrician/billing/*') ? 'active' : '' }}">
                    <i class="fa fa-credit-card"></i> <span>Billing</span>
                </a>
            </li>

            <li class="treeview {{ (request()->is('submittal') || request()->is('submittal/*') || request()->is('specification') || request()->is('specification/*')) ? 'active' : '' }}" style="height: auto;">
                <a href="#" class="{{ (request()->is('submittal') || request()->is('submittal/*') || request()->is('specification') || request()->is('specification/*')) ? 'active' : '' }}">
                    <i class="fa fa-file-text"></i>
                    <span>Submittals Dashboard</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu" style="display: {{ (request()->is('submittal') || request()->is('submittal/*') || request()->is('specification') || request()->is('specification/*')) ? 'block' : 'none' }};">
                    <li class="treeview mt-2">
                        <a href="{{ route('submittal.index') }}" class="{{ request()->is('submittal') && !request()->is('submittal/create') && !request()->is('submittal/*/edit') && !request()->has('status') && !request()->has('overdue') ? 'active' : '' }}">
                            <i class="fa fa-list"></i> <span>Total Submittals</span>
                        </a>
                    </li>
                    <li class="treeview mt-2">
                        <a href="{{ route('submittal.index', ['status' => 'pending']) }}" class="{{ request()->is('submittal') && request()->get('status') == 'pending' ? 'active' : '' }}">
                            <i class="fa fa-hourglass-start"></i> <span>Pending Submittals</span>
                        </a>
                    </li>
                    <li class="treeview mt-2">
                        <a href="{{ route('submittal.index', ['status' => 'approved']) }}" class="{{ request()->is('submittal') && request()->get('status') == 'approved' ? 'active' : '' }}">
                            <i class="fa fa-check"></i> <span>Approved Submittals</span>
                        </a>
                    </li>
                    <li class="treeview mt-2">
                        <a href="{{ route('submittal.index', ['status' => 'revise_resubmit']) }}" class="{{ request()->is('submittal') && request()->get('status') == 'revise_resubmit' ? 'active' : '' }}">
                            <i class="fa fa-edit"></i> <span>Needs Revisions</span>
                        </a>
                    </li>
                    <li class="treeview mt-2">
                        <a href="{{ route('submittal.index', ['overdue' => 'true']) }}" class="{{ request()->is('submittal') && request()->get('overdue') == 'true' ? 'active' : '' }}">
                            <i class="fa fa-exclamation-triangle"></i> <span>Overdue</span>
                        </a>
                    </li>
                    <li class="treeview mt-2">
                        <a href="{{ route('submittal.index', ['status' => 'sent']) }}" class="{{ request()->is('submittal') && request()->get('status') == 'sent' ? 'active' : '' }}">
                            <i class="fa fa-paper-plane"></i> <span>Sent To (vendors/GCs)</span>
                        </a>
                    </li>
                    <li class="treeview mt-2">
                        <a href="{{ route('specification.index') }}" class="{{ request()->is('specification') || request()->is('specification/*') ? 'active' : '' }}">
                            <i class="fa fa-search"></i> <span>Search Specifications</span>
                        </a>
                    </li>
                </ul>
            </li>
    </section>
</aside>
{{-- <script>
    $(document).ready(function() {
    // Toggle only the direct child submenus (i.e., prevent inner submenus from opening)
    $('.treeview > a').click(function(e) {
        var parent = $(this).parent('.treeview');
        
        // Toggle only the first level submenu
        var submenu = parent.find('.treeview-menu').first();
        
        // Check if the submenu is already active, if not, slide it down; if yes, slide it up
        submenu.stop(true, true).slideToggle();
        
        // Toggle 'active' class on parent
        parent.toggleClass('active');

        // Prevent event bubbling so inner submenus don't get toggled
        e.stopPropagation();
    });
});

</script> --}}