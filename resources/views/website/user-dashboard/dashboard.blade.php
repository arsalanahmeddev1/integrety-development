@extends('layouts.user.app')

@section('title', $page_title)
@push('css')
@endpush
@section('content')
  <section class="content-header">
    <h1>Project Manager Dashboard</h1>
  </section>

  <section class="content">
    <div class="row">
		<a href="{{ route('user.assigned-projects') }}" style="pointer:cursor;">
			<div class="col-md-3 col-sm-6 col-xs-12">
				<div class="info-box">
					<span class="info-box-icon bg-blue"><i class="fa fa-folder"></i></span>
					<div class="info-box-content">
						<span class="info-box-text">Assigned Projects</span>
						<span class="info-box-number">{{ $assignedProjects ?? 0 }}</span>
					</div>
				</div>
			</div>                         
		</a>
		<a href="{{ route('submittal.index') }}" style="pointer:cursor;">
			<div class="col-md-3 col-sm-6 col-xs-12">
				<div class="info-box">
					<span class="info-box-icon bg-green"><i class="fa fa-file-text"></i></span>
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
		<a href="{{ route('submittal.index', ['status' => 'approved']) }}" style="pointer:cursor;">
			<div class="col-md-3 col-sm-6 col-xs-12">
				<div class="info-box">
					<span class="info-box-icon bg-teal"><i class="fa fa-check"></i></span>
					<div class="info-box-content">
						<span class="info-box-text">Approved Submittals</span>
						<span class="info-box-number">{{ $approvedSubmittals ?? 0 }}</span>
					</div>
				</div>
			</div>
		</a>
		<a href="{{ route('submittal.index', ['status' => 'revise_resubmit']) }}" style="pointer:cursor;">
			<div class="col-md-3 col-sm-6 col-xs-12">
				<div class="info-box">
					<span class="info-box-icon bg-orange"><i class="fa fa-edit"></i></span>
					<div class="info-box-content">
						<span class="info-box-text">Needs Revisions</span>
						<span class="info-box-number">{{ $needsRevisions ?? 0 }}</span>
					</div>
				</div>
			</div>
		</a>
		<a href="{{ route('submittal.index', ['status' => 'sent']) }}" style="pointer:cursor;">
			<div class="col-md-3 col-sm-6 col-xs-12">
				<div class="info-box">
					<span class="info-box-icon bg-purple"><i class="fa fa-paper-plane"></i></span>
					<div class="info-box-content">
						<span class="info-box-text">Sent to</span>
						<span class="info-box-number">{{ $sentSubmittals ?? 0 }}</span>
					</div>
				</div>
			</div>
		</a>
		<a href="{{ route('submittal.index', ['overdue' => true]) }}" style="pointer:cursor;">
			<div class="col-md-3 col-sm-6 col-xs-12">
				<div class="info-box">
					<span class="info-box-icon bg-red"><i class="fa fa-exclamation-triangle"></i></span>
					<div class="info-box-content">
						<span class="info-box-text">Overdue Submittals</span>
						<span class="info-box-number">{{ $overdueSubmittals ?? 0 }}</span>
					</div>
				</div>
			</div>
		</a>
		<a href="{{ route('user.notifications') }}" style="pointer:cursor;">
			<div class="col-md-3 col-sm-6 col-xs-12">
				<div class="info-box">
					<span class="info-box-icon bg-indigo"><i class="fa fa-bell"></i></span>
					<div class="info-box-content">
						<span class="info-box-text">Notifications</span>
						<span class="info-box-number">{{ $notifications ?? 0 }}</span>
					</div>
				</div>
			</div>
		</a>
    </div>
  </section>
@endsection
