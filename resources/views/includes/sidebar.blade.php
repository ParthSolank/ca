<aside class="main-sidebar">
    <section class="sidebar">
      <div class="user-panel">
        <div class="pull-left image">
          <img src="{{ url('/dist/img/avatar5.png') }}" class="img-circle" alt="User Image">
        </div>
        <div class="pull-left info">
          <p>{{ Auth::user()->name }}</p>
        </div>
      </div>
      <ul class="sidebar-menu" data-widget="tree">
        <li class="{{ Request::is('admin/dashboard') ? 'active' : '' }}"><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a></li>
		
		<li class="{{ Request::is('admin/user') ? 'active' : '' }}">
          <a href="{{ route('user.index') }}"><i class="fa fa-user"></i> 
		  @can('see-only-super')
			<span>Admin User</span>
		  @endcan
		  @can('see-only-admin')
			<span>User</span>
		  @endcan
            <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
          </a>
        </li>
		@can('see-only-admin')
		<li class="{{ Request::is('admin/document') ? 'active' : '' }}">
          <a href="{{ route('document.index') }}"><i class="fa fa-user"></i>
			<span>Documents</span>
            <span class="pull-right-container">
              <small class="label pull-right bg-red">{{ $counts['unread_doc'] }}</small>
            </span>
          </a>
        </li>
		@endcan
      </ul>
    </section>
</aside>