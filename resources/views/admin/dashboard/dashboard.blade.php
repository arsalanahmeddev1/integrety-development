@extends('layouts.admin.app')
@section('title', $page_title)
@push('css')
@endpush
@section('content')
  <section class="content-header">
    <h1>Super Admin Dashboard</h1>
  </section>

  <section class="content">
    <div class="row">
		<a href="{{ route('admin.companies') }}" style="pointer:cursor;">
			<div class="col-md-3 col-sm-6 col-xs-12">
				<div class="info-box">
					<span class="info-box-icon bg-blue"><i class="fa fa-building"></i></span>
					<div class="info-box-content">
						<span class="info-box-text">Total Companies</span>
						<span class="info-box-number">{{ $totalCompanies ?? 0 }}</span>
					</div>
				</div>
			</div>                         
		</a>
		<a href="{{ route('admin.users') }}" style="pointer:cursor;">
			<div class="col-md-3 col-sm-6 col-xs-12">
				<div class="info-box">
					<span class="info-box-icon bg-green"><i class="fa fa-users"></i></span>
					<div class="info-box-content">
						<span class="info-box-text">Total Users</span>
						<span class="info-box-number">{{ $totalUsers ?? 0 }}</span>
					</div>
				</div>
			</div>
		</a>
		<a href="{{ route('admin.projects') }}" style="pointer:cursor;">
			<div class="col-md-3 col-sm-6 col-xs-12">
				<div class="info-box">
					<span class="info-box-icon bg-teal"><i class="fa fa-folder"></i></span>
					<div class="info-box-content">
						<span class="info-box-text">Global Projects</span>
						<span class="info-box-number">{{ $totalProjects ?? 0 }}</span>
					</div>
				</div>
			</div>
		</a>
		<a href="{{ route('admin.billing') }}" style="pointer:cursor;">
			<div class="col-md-3 col-sm-6 col-xs-12">
				<div class="info-box">
					<span class="info-box-icon bg-purple"><i class="fa fa-credit-card"></i></span>
					<div class="info-box-content">
						<span class="info-box-text">Total Revenue</span>
						<span class="info-box-number">${{ $totalRevenue ?? 0 }}</span>
					</div>
				</div>
			</div>
		</a>
		<a href="{{ route('submittal.index') }}" style="pointer:cursor;">
			<div class="col-md-3 col-sm-6 col-xs-12">
				<div class="info-box">
					<span class="info-box-icon bg-orange"><i class="fa fa-file-text"></i></span>
					<div class="info-box-content">
						<span class="info-box-text">Total Submittals</span>
						<span class="info-box-number">{{ $totalSubmittals ?? 0 }}</span>
					</div>
				</div>
			</div>
		</a>
		<a href="{{ route('submittal.index', ['status' => 'pending']) }}" style="pointer:cursor;">
			<div class="col-md-3 col-sm-6 col-xs-12">
				<div class="info-box">
					<span class="info-box-icon bg-yellow"><i class="fa fa-hourglass-start"></i></span>
					<div class="info-box-content">
						<span class="info-box-text">Pending Submittals</span>
						<span class="info-box-number">{{ $pendingSubmittals ?? 0 }}</span>
					</div>
				</div>
			</div>
		</a>
		<a href="{{ route('admin.notifications') }}" style="pointer:cursor;">
			<div class="col-md-3 col-sm-6 col-xs-12">
				<div class="info-box">
					<span class="info-box-icon bg-red"><i class="fa fa-bell"></i></span>
					<div class="info-box-content">
						<span class="info-box-text">System Alerts</span>
						<span class="info-box-number">{{ $systemAlerts ?? 0 }}</span>
					</div>
				</div>
			</div>
		</a>
		{{-- <a href="{{ route('specification.index') }}" style="pointer:cursor;">
			<div class="col-md-3 col-sm-6 col-xs-12">
				<div class="info-box">
					<span class="info-box-icon bg-indigo"><i class="fa fa-search"></i></span>
					<div class="info-box-content">
						<span class="info-box-text">Search Specifications</span>
						<span class="info-box-number">{{ $totalSpecifications ?? 0 }}</span>
					</div>
				</div>
			</div>
		</a> --}}
    </div>
  </section>
@endsection
