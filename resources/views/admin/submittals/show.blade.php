@extends((Auth::user()->hasRole('Admin') ? 'layouts.admin.app' :  (Auth::user()->hasRole('Electrician') ? 'layouts.electrician.app' : 'layouts.user.app')))
@section('content')

<section class="content-header">
	<div class="content-header-left">
		<h1>{{ $page_title }}</h1>
	</div>
	<div class="content-header-right">
		<a href="{{ route('submittal.index') }}" class="btn btn-primary btn-sm">View All</a>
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
							<td><strong>{{ $submittal->title }}</strong></td>
						</tr>
						<tr>
							<th>Project</th>
							<td>{{ optional($submittal->project)->name ?? 'N/A' }}</td>
						</tr>
						<tr>
							<th>Status</th>
							<td>
								@if($submittal->status == 'pending')
									<span class="label label-warning">Pending</span>
								@elseif($submittal->status == 'sent')
									<span class="label label-info">Sent</span>
								@elseif($submittal->status == 'approved')
									<span class="label label-success">Approved</span>
								@elseif($submittal->status == 'revise_resubmit')
									<span class="label label-danger">Needs Revisions</span>
								@elseif($submittal->status == 'rejected')
									<span class="label label-danger">Rejected</span>
								@else
									<span class="label label-default">{{ ucfirst(str_replace('_',' ', $submittal->status)) }}</span>
								@endif
							</td>
						</tr>
						<tr>
							<th>Created By</th>
							<td>{{ optional($submittal->createdBy)->name ?? 'N/A' }}</td>
						</tr>
						<tr>
							<th>Vendor Email</th>
							<td>{{ $submittal->vendor_email ?? 'N/A' }}</td>
						</tr>
						<tr>
							<th>Reminder Date</th>
							<td>
								@if($submittal->remind_at)
									<span class="label label-info">{{ $submittal->remind_at->format('d, F-Y H:i:s A') }}</span>
								@else
									N/A
								@endif
							</td>
						</tr>
						<tr>
							<th>Last Sent to Vendor</th>
							<td>
								@if($submittal->last_sent_to_vendor_at)
									<span class="label label-success">{{ $submittal->last_sent_to_vendor_at->format('d, F-Y H:i:s A') }}</span>
								@else
									N/A
								@endif
							</td>
						</tr>
						<tr>
							<th>Created Date</th>
							<td>
								<span class="label label-success">{{ date('d, F-Y H:i:s A', strtotime($submittal->created_at)) }}</span>
							</td>
						</tr>
						<tr>
							<th>Last Updated</th>
							<td>
								<span class="label label-info">{{ date('d, F-Y H:i:s A', strtotime($submittal->updated_at)) }}</span>
							</td>
						</tr>
						<tr>
							<th>Actions</th>
							<td>
								<a href="{{ route('submittal.edit', $submittal->id) }}" class="btn btn-primary btn-sm">
									<i class="fa fa-edit"></i> Edit
								</a>
								<a href="{{ route('submittal.export-pdf', $submittal->id) }}" class="btn btn-info btn-sm">
									<i class="fa fa-file-pdf-o"></i> Export PDF
								</a>
								@can('submittal-delete')
								<button class="btn btn-danger btn-sm delete" data-slug="{{ $submittal->id }}" data-del-url="{{ url('submittal', $submittal->id) }}">
									<i class="fa fa-trash"></i> Delete
								</button>
								@endcan
							</td>
						</tr>
					</table>
				</div>
			</div>

			@if($submittal->sections->count() > 0)
			<div class="box box-primary">
				<div class="box-header with-border">
					<h3 class="box-title">Sections</h3>
				</div>
				<div class="box-body">
					<div class="table-responsive">
						<table class="table table-bordered">
							<thead>
								<tr>
									<th>Spec Section</th>
									<th>Title</th>
									<th>Manufacturer</th>
									<th>Product Type</th>
									<th>Included</th>
								</tr>
							</thead>
							<tbody>
								@foreach($submittal->sections as $section)
								<tr>
									<td>{{ $section->spec_section ?? 'N/A' }}</td>
									<td>{{ $section->title ?? 'N/A' }}</td>
									<td>{{ $section->manufacturer ?? 'N/A' }}</td>
									<td>{{ $section->product_type ?? 'N/A' }}</td>
									<td>
										@if($section->included)
											<span class="label label-success">Yes</span>
										@else
											<span class="label label-danger">No</span>
										@endif
									</td>
								</tr>
								@endforeach
							</tbody>
						</table>
					</div>
				</div>
			</div>
			@endif

			@if($submittal->timelineEvents->count() > 0)
			<div class="box box-default">
				<div class="box-header with-border">
					<h3 class="box-title">Timeline Events</h3>
				</div>
				<div class="box-body">
					<div class="timeline">
						@foreach($submittal->timelineEvents()->orderByDesc('created_at')->get() as $event)
						<div class="time-label">
							<span class="bg-blue">{{ $event->created_at->format('M d, Y') }}</span>
						</div>
						<div>
							<i class="fa fa-circle-o bg-blue"></i>
							<div class="timeline-item">
								<span class="time"><i class="fa fa-clock-o"></i> {{ $event->created_at->format('H:i') }}</span>
								<h3 class="timeline-header">{{ ucfirst(str_replace('_',' ', $event->event_type)) }}</h3>
								@if($event->message)
								<div class="timeline-body">{{ $event->message }}</div>
								@endif
							</div>
						</div>
						@endforeach
					</div>
				</div>
			</div>
			@endif
		</div>
	</div>
</section>
@endsection

@push('js')
<script>
	$(document).ready(function() {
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
								Swal.fire(
									'Deleted!',
									'Submittal has been deleted.',
									'success'
								).then(() => {
									window.location.href = '{{ route("submittal.index") }}';
								});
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
