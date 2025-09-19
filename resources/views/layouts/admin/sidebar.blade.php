<aside class="main-sidebar" style="margin-top: 120px;">
    <section class="sidebar">
        <ul class="sidebar-menu"> 

            <li class="treeview mt-2">
                <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard') || request()->is('profile/*') ? 'active' : '' }}">
                    <i class="fa fa-laptop"></i> <span>Dashboard</span>
                </a>
            </li>
            @can('role-list')
                <li class="treeview">
                    <a href="{{ route('role.index') }}" class="{{ request()->is('role') || request()->is('role/create') || request()->is('role/*/edit') ? 'active' : '' }}">
                        <i class="fa fa-user-plus"></i> <span>Roles</span>
                    </a>
                </li>
            @endcan
            @can('permission-list')
                <li class="treeview">
                    <a href="{{ route('permission.index') }}" class="{{ request()->is('permission') || request()->is('permission/create') || request()->is('permission/*/edit') ? 'active' : '' }}">
                        <i class="fa fa-lock"></i> <span>Permissions</span>
                    </a>
                </li>
            @endcan  
            

            <li class="treeview {{ (request()->is('page') || request()->is('page/*') || request()->is('page_setting/*') || request()->is('homeslider') || request()->is('homeslider/create') || request()->is('homeslider/*/edit') || request()->is('banner') || request()->is('banner/create') || request()->is('banner/*/edit') ||  request()->is('contactus') || request()->is('package') || request()->is('package/create') || request()->is('package/*/edit') || request()->is('key_feature') || request()->is('key_feature/create') || request()->is('key_feature/*/edit') || request()->is('key_feature/*') || request()->is('testimonial') || request()->is('testimonial/create') || request()->is('testimonial/*/edit') ) ? 'active' : '' }}" style="height: auto;">
                <a href="#" class="{{ (request()->is('page') || request()->is('page/*') || request()->is('page_setting/*')  || request()->is('homeslider') || request()->is('homeslider/create') || request()->is('homeslider/*/edit') || request()->is('banner') || request()->is('banner/create') || request()->is('banner/*/edit') ||  request()->is('contactus') || request()->is('package') || request()->is('package/create') || request()->is('package/*/edit') || request()->is('key_feature') || request()->is('key_feature/create') || request()->is('key_feature/*/edit') || request()->is('key_feature/*') || request()->is('testimonial') || request()->is('testimonial/create') || request()->is('testimonial/*/edit') ) ? 'active' : '' }}">
                    <i class="fa fa-files-o"></i>
                    <span>Website Dashboard</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu" style="display: {{ (request()->is('page') || request()->is('page/*') || request()->is('page_setting/*')  || request()->is('homeslider') || request()->is('homeslider/create') || request()->is('homeslider/*/edit') || request()->is('banner') || request()->is('banner/create') || request()->is('banner/*/edit') ||  request()->is('contactus') || request()->is('package') || request()->is('package/create') || request()->is('package/*/edit') || request()->is('key_feature') || request()->is('key_feature/create') || request()->is('key_feature/*/edit') || request()->is('key_feature/*') || request()->is('testimonial') || request()->is('testimonial/create') || request()->is('testimonial/*/edit') ) ? 'block' : 'none' }};">
                
                    @can('page-list')
                        <li class="treeview mt-2">
                            <a href="{{ route('page.index') }}" class="{{ request()->is('page') || request()->is('page/*') || request()->is('page_setting/*') ? 'active' : '' }}">
                                <i class="fa fa-cog"></i> <span>Site Settings CMS</span>
                            </a>
                        </li>
                    @endcan

                
                    @can('banner-list')
                        <li class="treeview mt-2">
                            <a href="{{ route('banner.index') }}" class="{{ request()->is('banner') || request()->is('banner/create') || request()->is('banner/*/edit') ? 'active' : '' }}">
                                <i class="fa fa-picture-o"></i> <span>All Banners</span>
                            </a>
                        </li>
                    @endcan

                    @can('homeslider-list')
                        <li class="treeview mt-2">
                            <a href="{{ route('homeslider.index') }}" class="{{ request()->is('homeslider') || request()->is('homeslider/create') || request()->is('homeslider/*/edit') ? 'active' : '' }}">
                                <i class="fa fa-tasks"></i> <span>Home Banner Slider</span>
                            </a>
                        </li>
                    @endcan

                    @can('key_feature-list')
                        <li class="treeview mt-2">
                            <a href="{{ route('key_feature.index') }}" class="{{ request()->is('key_feature') || request()->is('key_feature/create') || request()->is('key_feature/*/edit') || request()->is('key_feature/*') ? 'active' : '' }}">
                                <i class="fa fa-star"></i> <span>All Key Features</span>
                            </a>
                        </li>
                    @endcan

                    @can('testimonial-list')
                        <li class="treeview mt-2">
                            <a href="{{ route('testimonial.index') }}" class="{{ request()->is('testimonial') || request()->is('testimonial/create') || request()->is('testimonial/*/edit') ? 'active' : '' }}">
                                <i class="fa fa-envelope"></i> <span>All Testimonials</span>
                            </a>
                        </li>
                    @endcan

                    @can('contactus-list')
                        <li class="treeview mt-2">
                            <a href="{{ route('contactus.index') }}" class="{{ request()->is('contactus') || request()->is('contactus/create') || request()->is('contactus/*/edit') ? 'active' : '' }}">
                                <i class="fa fa-envelope"></i> <span>All Contact Us</span>
                            </a>
                        </li>
                    @endcan
                    @can('package-list')
                        <li class="treeview mt-2">
                            <a href="{{ route('package.index') }}" class="{{ request()->is('package') || request()->is('package/create') || request()->is('package/*/edit') ? 'active' : '' }}">
                                <i class="fa fa-gift"></i> <span>All Packages</span>
                            </a>
                        </li>
                    @endcan 
                    @can('services-list')
                        <li class="treeview mt-2">
                            <a href="{{ route('services.index') }}" class="{{ request()->is('services') || request()->is('services/create') || request()->is('services/*/edit') ? 'active' : '' }}">
                                <i class="fa fa-cogs"></i> <span>All Services</span>
                            </a>
                        </li>
                    @endcan 
                    @can('meet_the_team-list')
                        <li class="treeview mt-2">
                            <a href="{{ route('meet_the_team.index') }}" class="{{ request()->is('meet_the_team') || request()->is('meet_the_team/create') || request()->is('meet_the_team/*/edit') ? 'active' : '' }}">
                                <i class="fa fa-users"></i> <span>All Teams</span>
                            </a>
                        </li>
                    @endcan 

                </ul>
            </li>
            {{-- Super Admin Navigation --}}
            <li class="treeview mt-2">
                <a href="{{ route('admin.companies') }}" class="{{ request()->is('admin/companies') || request()->is('admin/companies/*') ? 'active' : '' }}">
                    <i class="fa fa-building"></i> <span>Companies</span>
                </a>
            </li>

            <li class="treeview mt-2">
                <a href="{{ route('admin.users') }}" class="{{ request()->is('admin/users') || request()->is('admin/users/*') ? 'active' : '' }}">
                    <i class="fa fa-users"></i> <span>Users</span>
                </a>
            </li>

            <li class="treeview mt-2">
                <a href="{{ route('admin.projects') }}" class="{{ request()->is('admin/projects') || request()->is('admin/projects/*') ? 'active' : '' }}">
                    <i class="fa fa-folder"></i> <span>Projects (Global)</span>
                </a>
            </li>

            <li class="treeview mt-2">
                <a href="{{ route('admin.billing') }}" class="{{ request()->is('admin/billing') || request()->is('admin/billing/*') ? 'active' : '' }}">
                    <i class="fa fa-credit-card"></i> <span>Billing</span>
                </a>
            </li>

            <li class="treeview mt-2">
                <a href="{{ route('admin.notifications') }}" class="{{ request()->is('admin/notifications') || request()->is('admin/notifications/*') ? 'active' : '' }}">
                    <i class="fa fa-bell"></i> <span>Notifications</span>
                </a>
            </li>

            <li class="treeview mt-2">
                <a href="{{ route('admin.profile') }}" class="{{ request()->is('admin/profile') || request()->is('admin/profile/*') ? 'active' : '' }}">
                    <i class="fa fa-user"></i> <span>Profile</span>
                </a>
            </li>


            {{-- @can('submittal-list')
            <li class="treeview mt-2">
                <a href="{{ route('submittal.index') }}" class="{{ request()->is('submittal') || request()->is('submittal/create') || request()->is('submittal/*/edit') ? 'active' : '' }}">
                    <i class="fa fa-file-pdf-o"></i> <span>Submittal</span>
                </a>
            </li>
            @endcan

            <li class="treeview mt-2">
                <a href="{{ route('cover-templates.index') }}" class="{{ request()->is('cover-templates') || request()->is('cover-templates/create') ? 'active' : '' }}">
                    <i class="fa fa-file-text-o"></i> <span>Cover Templates</span>
                </a>
            </li>

            <li class="treeview {{ (request()->is('project_category') || request()->is('project_category/create') || request()->is('project_category/*/edit') || request()->is('projects') || request()->is('projects/create') || request()->is('projects/*/edit') || request()->is('projects/*') || request()->is('documents') || request()->is('documents/create') || request()->is('documents/*/edit') || request()->is('documents/*') ) ? 'active' : '' }}" style="height: auto;">
                <a href="#" class="{{ (request()->is('project_category') || request()->is('project_category/create') || request()->is('project_category/*/edit') || request()->is('projects') || request()->is('projects/create') || request()->is('projects/*/edit') || request()->is('projects/*') || request()->is('documents') || request()->is('documents/create') || request()->is('documents/*/edit') || request()->is('documents/*') ) ? 'active' : '' }}">
                    <i class="fa fa-files-o"></i>
                    <span>Project Management</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>

                <ul class="treeview-menu" style="display: {{ (request()->is('project_category') || request()->is('project_category/create') || request()->is('project_category/*/edit') || request()->is('projects') || request()->is('projects/create') || request()->is('projects/*/edit') || request()->is('projects/*') || request()->is('documents') || request()->is('documents/create') || request()->is('documents/*/edit') || request()->is('documents/*') ) ? 'block' : 'none' }};">

                    <li class="treeview mt-2 {{ (request()->is('project_category') || request()->is('project_category/create') || request()->is('project_category/*/edit') || request()->is('projects') || request()->is('projects/create') || request()->is('projects/*/edit') || request()->is('projects/*') || request()->is('documents') || request()->is('documents/create') || request()->is('documents/*/edit') || request()->is('documents/*')) ? 'active' : '' }}" style="height: auto;">
                        <a href="#" class="{{ (request()->is('project_category') || request()->is('project_category/create') || request()->is('project_category/*/edit') || request()->is('projects') || request()->is('projects/create') || request()->is('projects/*/edit') || request()->is('projects/*') || request()->is('documents') || request()->is('documents/create') || request()->is('documents/*/edit') || request()->is('documents/*')) ? 'active' : '' }}">
                            <i class="fa fa-files-o"></i>
                            <span>Project Listings</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
        
                        <ul class="treeview-menu" style="display: {{ (request()->is('projects') || request()->is('projects/create') || request()->is('projects/*/edit') || request()->is('projects/*') || request()->is('project_category') || request()->is('project_category/create') || request()->is('project_category/*/edit') || request()->is('documents') || request()->is('documents/create') || request()->is('documents/*/edit') || request()->is('documents/*')) ? 'block' : 'none' }};">
                        
                            @can('project_category-list')
                            <li class="treeview mt-2">
                                <a href="{{ route('project_category.index') }}" class="{{ request()->is('project_category') || request()->is('project_category/create') || request()->is('project_category/*/edit') ? 'active' : '' }}">
                                    <i class="fa fa-code-fork"></i> <span>Project Categories</span>
                                </a>
                            </li>
                            @endcan
                           
                            @can('projects-list')
                            <li class="treeview mt-2">
                                <a href="{{ route('projects.index') }}" class="{{ request()->is('projects') || request()->is('projects/create') || request()->is('projects/*/edit') || request()->is('projects/*') ? 'active' : '' }}">
                                    <i class="fa fa-sitemap"></i> <span>All Projects</span>
                                </a>
                            </li>
                            @endcan 
                        </ul>
                    </li>
                </ul>
            </li> --}}

            {{-- <li class="treeview {{ (request()->is('jobpost') || request()->is('jobpost/create') || request()->is('jobpost/*/edit') || request()->is('jobcategory') || request()->is('jobcategory/create') || request()->is('jobcategory/*/edit') ) ? 'active' : '' }}" style="height: auto;">
                <a href="#" class="{{ (request()->is('jobpost') || request()->is('jobpost/create') || request()->is('jobpost/*/edit') || request()->is('jobcategory') || request()->is('jobcategory/create') || request()->is('jobcategory/*/edit') ) ? 'active' : '' }}">
                    <i class="fa fa-files-o"></i>
                    <span>Job Post Management</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>

                <ul class="treeview-menu" style="display: {{ (request()->is('jobpost') || request()->is('jobpost/create') || request()->is('jobpost/*/edit') || request()->is('jobcategory') || request()->is('jobcategory/create') || request()->is('jobcategory/*/edit') ) ? 'block' : 'none' }};">
                    <li class="treeview mt-2 {{ (request()->is('jobpost') || request()->is('jobpost/create') || request()->is('jobpost/*/edit') || request()->is('jobcategory') || request()->is('jobcategory/create') || request()->is('jobcategory/*/edit')) ? 'active' : '' }}" style="height: auto;">
                        <a href="#" class="{{ (request()->is('jobpost') || request()->is('jobpost/create') || request()->is('jobpost/*/edit') || request()->is('jobcategory') || request()->is('jobcategory/create') || request()->is('jobcategory/*/edit')) ? 'active' : '' }}">
                            <i class="fa fa-files-o"></i>
                            <span>Job Post Listings</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
        
                        <ul class="treeview-menu" style="display: {{ (request()->is('jobcategory') || request()->is('jobcategory/create') || request()->is('jobcategory/*/edit') || request()->is('jobpost') || request()->is('jobpost/create') || request()->is('jobpost/*/edit')) ? 'block' : 'none' }};">
                        
                            @can('jobcategory-list')
                            <li class="treeview mt-2">
                                <a href="{{ route('jobcategory.index') }}" class="{{ request()->is('jobcategory') || request()->is('jobcategory/create') || request()->is('jobcategory/*/edit') ? 'active' : '' }}">
                                    <i class="fa fa-sitemap"></i> <span>Job Post Category</span>
                                </a>
                            </li>
                            @endcan

                            @can('jobpost-list')
                            <li class="treeview mt-2">
                                <a href="{{ route('jobpost.index') }}" class="{{ request()->is('jobpost') || request()->is('jobpost/create') || request()->is('jobpost/*/edit') ? 'active' : '' }}">
                                    <i class="fa fa-code-fork"></i> <span>Job Post</span>
                                </a>
                            </li>
                            @endcan
                        </ul>
                    </li>

         
                </ul>
            </li> --}}
             
            {{-- @can('submittal-list')
            <li class="treeview mt-2">
                <a href="{{ route('submittal.index') }}" class="{{ request()->is('submittal') || request()->is('submittal/create') || request()->is('submittal/*/edit') ? 'active' : '' }}">
                    <i class="fa fa-sitemap"></i> <span>Submittal</span>
                </a>
            </li>
            @endcan  --}}

            {{-- <li class="treeview {{ (request()->is('specification') || request()->is('specification/*')) ? 'active' : '' }}" style="height: auto;">
                <a href="{{ route('specification.index') }}" class="{{ (request()->is('specification') || request()->is('specification/*')) ? 'active' : '' }}">
                    <i class="fa fa-search"></i> <span>Search Specifications</span>
                </a>
            </li> --}}
        </ul>
    </section>
</aside>