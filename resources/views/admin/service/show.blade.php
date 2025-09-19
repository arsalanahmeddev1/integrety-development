@extends('layouts.admin.app')
@section('content')

<section class="content-header">
	<div class="content-header-left">
		<h1>{{ $page_title }}</h1>
	</div>
	<div class="content-header-right">
		<a href="{{ route('services.index') }}" class="btn btn-primary btn-sm">View All</a>
	</div>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<div class="box-body">
					<table class="table bordered">
						<tr>
							<th>Title</th>
							<td><strong>{{ $model->title }}</strong></td>
						</tr>
						<tr>
							<th>Description</th>
							<td>{!! $model->description !!}</td>
						</tr>
						<tr>
							<th>Status</th>
							<td>
								@if($model->status)
									<span class="label label-success">Active</span>
								@else 
									<span class="label label-danger">In-Active</span>
								@endif
							</td>
						</tr>
						<tr>
							<th>Date</th>
							<td>
								<span class="label label-success">{{ date('d, F-Y H:i:s A', strtotime($model->created_at)) }}</span>
							</td>
						</tr>
					</table>
				</div>
			</div>
		</div>
	</div>
</section>
@endsection