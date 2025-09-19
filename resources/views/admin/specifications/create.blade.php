@extends('layouts.admin.app')
@section('title', $page_title)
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
			<form action="{{ route('specification.store') }}" id="regform" class="form-horizontal" enctype="multipart/form-data" method="post" accept-charset="utf-8">
				@csrf
				<div class="box box-info">
					<div class="box-body"> 
						<div class="form-group">
							<label for="" class="col-sm-2 control-label">Project<span style="color: red">*</span></label>
							<div class="col-sm-9">
								<select name="project_id" class="form-control" required>
									<option value="">Select a project</option>
									@foreach($projects as $project)
										<option value="{{ $project->id }}">{{ $project->name }}</option>
									@endforeach
								</select>
								<span style="color: red">{{ $errors->first('project_id') }}</span>
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-2 control-label">Specification File<span style="color: red">*</span></label>
							<div class="col-sm-6" style="padding-top:5px">
								<input type="file" class="form-control" accept=".pdf,.doc,.docx" name="spec_file" id="spec_file" required>
								<span style="color: red">{{ $errors->first('spec_file') }}</span>
								<small class="text-muted">Accepted formats: PDF, DOC, DOCX</small>
							</div>
							<div class="col-sm-4">
								<div id="file_preview" style="display: none;">
									<i class="fa fa-file-pdf-o" style="font-size: 50px; color: #d32f2f;"></i>
									<p id="file_name"></p>
								</div>
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-2 control-label"></label>
							<div class="col-sm-6">
								<button type="submit" class="btn btn-success pull-left">Upload Specification</button>
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</section>
@endsection

@push('js')
<script>
	$(document).ready(function() {
		$('#spec_file').on('change', function() {
			var file = this.files[0];
			if (file) {
				$('#file_name').text(file.name);
				$('#file_preview').show();
				
				// Change icon based on file type
				var icon = $('#file_preview i');
				if (file.type === 'application/pdf') {
					icon.removeClass().addClass('fa fa-file-pdf-o').css('color', '#d32f2f');
				} else if (file.type.includes('word') || file.name.endsWith('.doc') || file.name.endsWith('.docx')) {
					icon.removeClass().addClass('fa fa-file-word-o').css('color', '#2b579a');
				} else {
					icon.removeClass().addClass('fa fa-file-o').css('color', '#666');
				}
			} else {
				$('#file_preview').hide();
			}
		});
	});
</script>
@endpush
