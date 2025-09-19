@extends('layouts.admin.app')
@section('content')

<section class="content-header">
	<div class="content-header-left">
		<h1>{{ $page_title }}</h1>
	</div>
	<div class="content-header-right">
		<a href="{{ route('specification.index') }}" class="btn btn-primary btn-sm">View All</a>
	</div>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<div class="box-body">
					<table class="table bordered">
						<tr>
							<th>Project</th>
							<td><strong>{{ optional($specification->project)->name ?? 'N/A' }}</strong></td>
						</tr>
						<tr>
							<th>Filename</th>
							<td>{{ $specification->original_filename }}</td>
						</tr>
						<tr>
							<th>File Size</th>
							<td>
								@if(file_exists(public_path('storage/' . $specification->stored_path)))
									{{ number_format(filesize(public_path('storage/' . $specification->stored_path)) / 1024, 2) }} KB
								@else
									N/A
								@endif
							</td>
						</tr>
						<tr>
							<th>File Type</th>
							<td>
								@if(str_ends_with($specification->original_filename, '.pdf'))
									<span class="label label-danger">PDF Document</span>
								@elseif(str_ends_with($specification->original_filename, ['.doc', '.docx']))
									<span class="label label-primary">Word Document</span>
								@else
									<span class="label label-default">Document</span>
								@endif
							</td>
						</tr>
						<tr>
							<th>Uploaded By</th>
							<td>{{ optional($specification->uploadedBy)->name ?? 'N/A' }}</td>
						</tr>
						<tr>
							<th>Upload Date</th>
							<td>
								<span class="label label-success">{{ date('d, F-Y H:i:s A', strtotime($specification->created_at)) }}</span>
							</td>
						</tr>
						<tr>
							<th>Last Updated</th>
							<td>
								<span class="label label-info">{{ date('d, F-Y H:i:s A', strtotime($specification->updated_at)) }}</span>
							</td>
						</tr>
						<tr>
							<th>Actions</th>
							<td>
								<a href="{{ route('specification.download', $specification->id) }}" class="btn btn-success btn-sm">
									<i class="fa fa-download"></i> Download File
								</a>
								@can('specification-edit')
								<a href="{{ route('specification.edit', $specification->id) }}" class="btn btn-primary btn-sm">
									<i class="fa fa-edit"></i> Edit
								</a>
								@endcan
							</td>
						</tr>
					</table>
				</div>
			</div>
		</div>
	</div>
</section>
@endsection
