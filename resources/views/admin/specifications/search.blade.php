@extends((Auth::user()->hasRole('Admin') ? 'layouts.admin.app' :  (Auth::user()->hasRole('Electrician') ? 'layouts.electrician.app' : 'layouts.user.app')))
@section('title', $page_title)
@section('content')
<input type="hidden" id="page_url" value="{{ route('specification.search') }}">
<section class="content-header">
	<div class="content-header-left">
		<h1>{{ $page_title }}</h1>
	</div>
	@can('specification-create')
	<div class="content-header-right">
		<a href="{{ route('specification.create') }}" class="btn btn-primary btn-sm">Add Specification</a>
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
							<input type="text" id="search" class="form-control" placeholder="Search by filename">
						</div>
						<div class="d-flex col-sm-5">
							<select name="" id="status" class="form-control status" style="margin-bottom:5px">
								<option value="All" selected>Search by project</option>
								@foreach(\App\Models\Project::all() as $project)
									<option value="{{ $project->id }}">{{ $project->name }}</option>
								@endforeach
							</select>
						</div>
					</div>
					<div class="card-body table-responsive p-0">
						<table id="" class="table table-hover table-bordered">
							<thead>
								<tr>
									<th>SL</th>
									<th>Project</th>
									<th>Filename</th>
									<th>Uploaded by</th>
									<th>Upload Date</th>
									<th width="140">Action</th>
								</tr>
							</thead>
							<tbody id="body">
								@foreach($models as $key=>$model)
								<tr id="id-{{ $model->id }}">
									<td>{{ $models->firstItem()+$key }}.</td>
									<td>{{ optional($model->project)->name ?? 'N/A' }}</td>
									<td>{!! \Illuminate\Support\Str::limit($model->original_filename,40) !!}</td>
									<td>{!! isset($model->uploadedBy)?$model->uploadedBy->name:'N/A' !!}</td>
									<td>
										<span class="label label-success">{{ date('d, F-Y H:i:s A', strtotime($model->created_at)) }}</span>
									</td>
									<td width="250px">
										<a href="{{route('specification.show', $model->id)}}" data-toggle="tooltip" data-placement="top" title="Show specification" class="btn btn-info btn-xs"><i class="fa fa-eye"></i> Show</a>
										@can('specification-edit')
										<a href="{{route('specification.edit', $model->id)}}" data-toggle="tooltip" data-placement="top" title="Edit specification" class="btn btn-primary btn-xs"><i class="fa fa-edit"></i> Edit</a>
										@endcan
										<a href="{{route('specification.download', $model->id)}}" data-toggle="tooltip" data-placement="top" title="Download file" class="btn btn-success btn-xs"><i class="fa fa-download"></i> Download</a>
										@can('specification-delete')
										<button class="btn btn-danger btn-xs delete" data-slug="{{ $model->id }}" data-del-url="{{ url('specification', $model->id) }}"><i class="fa fa-trash"></i> Delete</button>
										@endcan
									</td>
								</tr>
								@endforeach
								<tr>
									<td colspan="6">
										Displying {{$models->firstItem()}} to {{$models->lastItem()}} of {{$models->total()}} records
										<div class="d-flex justify-content-center">
											{!! $models->links('pagination::bootstrap-4') !!}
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
<script>
	$(document).ready(function() {
		// Search functionality
		$('#search').on('keyup', function() {
			var search = $(this).val();
			var project_id = $('#status').val();
			var page_url = $('#page_url').val();
			
			$.ajax({
				url: page_url,
				type: 'GET',
				data: {search: search, project_id: project_id},
				success: function(response) {
					$('#body').html($(response).find('#body').html());
				}
			});
		});

		// Project filter
		$('#status').on('change', function() {
			var project_id = $(this).val();
			var search = $('#search').val();
			var page_url = $('#page_url').val();
			
			$.ajax({
				url: page_url,
				type: 'GET',
				data: {search: search, project_id: project_id},
				success: function(response) {
					$('#body').html($(response).find('#body').html());
				}
			});
		});

		//delete record
		$('.delete').on('click', function() {
			var slug = $(this).attr('data-slug');
			var delete_url = $(this).attr('data-del-url');
			Swal.fire({
				title: 'Are you sure?',
				text: "You won't be able to revert this!",
				icon: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Yes, delete it!'
			}).then((result) => {
				if (result.isConfirmed) {
					$.ajaxSetup({
						headers: {
							'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
						}
					});
					$.ajax({
						url: delete_url,
						type: 'DELETE',
						success: function(response) {
							if (response) {
								$('#id-' + slug).hide();
								Swal.fire(
									'Deleted!',
									'Your file has been deleted.',
									'success'
								)
							} else {
								Swal.fire(
									'Not Deleted!',
									'Sorry! Something went wrong.',
									'danger'
								)
							}
						}
					});
				}
			})
		});
	});
</script>
@endpush