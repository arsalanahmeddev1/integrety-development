@extends('layouts.admin.app')
@section('content')

<style>
.feature-card {
	background: #282828;
	border: 1px solid #404040;
	border-radius: 12px;
	padding: 32px;
	margin: 20px 0;
	box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
	position: relative;
	overflow: hidden;
	max-width: 600px;
}

.feature-card::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	height: 2px;
	background: linear-gradient(90deg, #007bff, #28a745);
}

.feature-title {
	color: #E0E0E0;
	font-size: 28px;
	font-weight: 700;
	margin: 0 0 24px 0;
	line-height: 1.2;
}

.feature-description {
	font-size: 16px;
	line-height: 1.6;
	margin-bottom: 32px;
	color: #B0B0B0;
}

.feature-meta {
	display: flex;
	flex-direction: column;
	gap: 16px;
}

.meta-item {
	display: flex;
	align-items: center;
	gap: 12px;
}

.meta-label {
	color: #A0A0A0;
	font-weight: 600;
	font-size: 14px;
	min-width: 80px;
}

.status-badge {
	padding: 6px 16px;
	border-radius: 20px;
	font-size: 12px;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: 0.5px;
}

.status-active {
	background: #28a745;
	color: white;
}

.status-inactive {
	background: #dc3545;
	color: white;
}

.date-badge {
	background: #404040;
	color: #E0E0E0;
	padding: 6px 16px;
	border-radius: 20px;
	font-size: 12px;
	font-weight: 500;
}

@media (max-width: 768px) {
	.feature-card {
		padding: 24px;
		margin: 16px 0;
	}
	
	.feature-title {
		font-size: 24px;
	}
	
	.feature-meta {
		gap: 12px;
	}
	
	.meta-item {
		flex-direction: column;
		align-items: flex-start;
		gap: 8px;
	}
}
</style>
<section class="content-header">
	<div class="content-header-left">
		<h1>Show Key Feature Details</h1>
	</div>
	<div class="content-header-right">
		<a href="{{ route('key_feature.index') }}" class="btn btn-primary btn-sm">View All</a>
	</div>
</section>

<div class="container-fluid">
	<div class="row justify-content-center">
		<div class="col-md-8">
			<div class="feature-card">
				<h2 class="feature-title">{{ $key_feature->title }}</h2>
				<p class="feature-description">{!! $key_feature->description !!}</p>
				
				<div class="feature-meta">
					<div class="meta-item">
						<span class="meta-label">Status:</span>
						@if($key_feature->status)
							<span class="status-badge status-active">Active</span>
						@else 
							<span class="status-badge status-inactive">Inactive</span>
						@endif
					</div>
					
					<div class="meta-item">
						<span class="meta-label">Created:</span>
						<span class="date-badge">{{ date('d, F Y H:i:s A', strtotime($key_feature->created_at)) }}</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

@endsection