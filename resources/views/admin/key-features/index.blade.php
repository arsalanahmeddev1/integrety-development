@extends('layouts.admin.app')
@section('title', $page_title)
@section('content')
<input type="hidden" id="page_url" value="{{ route('key_feature.index') }}">
<section class="content-header">
	<div class="content-header-left">
		<h1>{{ $page_title }}</h1>
	</div>
	@can('key_feature-create')
	<div class="content-header-right">
		<a href="{{ route('key_feature.create') }}" class="btn btn-primary btn-sm">Add Key Feature</a>
	</div>
	@endcan
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			@if (session('status'))
			<div class="callout callout-success">
				{{ session('status') }}
			</div>
			@endif

			<div class="box box-info">
				<div class="box-body">
					<div class="row">
						<div class="col-sm-1">Search:</div>
						<div class="d-flex col-sm-6">
							<input type="text" id="search" class="form-control" placeholder="Search by title">
						</div>
						<div class="d-flex col-sm-5">
							<select name="" id="status" class="form-control status" style="margin-bottom:5px">
								<option value="All" selected>Search by status</option>
								<option value="1">Active</option>
								<option value="2">In-Active</option>
							</select>
						</div>
					</div>
					<div class="card-body table-responsive p-0">
						<table id="" class="table table-hover table-bordered">
							<thead>
								<tr>
									<th width="30">SL</th>
									<th>Title</th>
									<th>Description</th> 
									<th>Status</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody id="body">
								@foreach($key_features as $key=>$key_feature)
								<tr id="id-{{ $key_feature->id }}">
									<td>{{ $key_features->firstItem()+$key }}.</td> 	
									<td>{{ $key_feature->title }}</td>
									<td>{{ $key_feature->description }}</td>
									<td>
										@if($key_feature->status)
										<span class="label label-success">Active</span>
										@else
										<span class="label label-danger">In-Active</span>
										@endif
									</td>
									<td>
										{{-- @can('key_feature-show') --}}
										<a href="{{route('key_feature.show', $key_feature->id)}}" data-toggle="tooltip" data-placement="top" title="View" class="btn btn-info btn-xs"><i class="fa fa-eye"></i> View</a>
										{{-- @endcan --}}
										@can('key_feature-edit')
										<a href="{{route('key_feature.edit', $key_feature->id)}}" data-toggle="tooltip" data-placement="top" title="Edit" class="btn btn-primary btn-xs"><i class="fa fa-edit"></i> Edit</a>
										@endcan
										@can('key_feature-delete')
										<button class="btn btn-danger btn-xs delete" data-slug="{{ $key_feature->id }}" data-del-url="{{ url('key_feature', $key_feature->id) }}" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i> Delete</button>
										@endcan
									</td>
								</tr>
								@endforeach
								<tr>
									<td colspan="8">
										Displying {{$key_features->firstItem()}} to {{$key_features->lastItem()}} of {{$key_features->total()}} records
										<div class="d-flex justify-content-center">
											{!! $key_features->links('pagination::bootstrap-4') !!}
										</div>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

@endsection

@push('js')
@endpush