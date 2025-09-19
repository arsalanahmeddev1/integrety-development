@extends((Auth::user()->hasRole('Admin') ? 'layouts.admin.app' :  (Auth::user()->hasRole('Electrician') ? 'layouts.electrician.app' : 'layouts.user.app')))
@section('title', $page_title)
@section('content')
<section class="content-header">
	<div class="content-header-left">
		<h1>{{ $page_title }}</h1>
	</div>
	<div class="content-header-right">
		<a href="{{ route('package.index') }}" class="btn btn-primary btn-sm">View All</a>
	</div>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
		<form action="{{ route('package.update', $model->id) }}" id="regform" class="form-horizontal" enctype="multipart/form-data" method="post" accept-charset="utf-8">
				@csrf
				{{ method_field('PATCH') }}
				<div class="box box-info">
					<div class="box-body">
						<div class="form-group">
							<label for="" class="col-sm-2 control-label">Title <span style="color:red">*</span></label>
							<div class="col-sm-9">
								<input type="text" autocomplete="off" class="form-control" name="title" value="{{$model->title}}" required>
							</div>
						</div>

						<div class="form-group">
							<label for="package_for" class="col-sm-2 control-label">Package for <span style="color:red">*</span></label>
							<div class="col-sm-9">
								<select class="form-control" name="package_for" id="package_for" required>
									<option value="" disabled {{ is_null($model->package_for) ? 'selected' : '' }}>Choose one</option>
									@foreach($roles as $role)
										<option value="{{ $role->id }}" {{ $model->package_for == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
									@endforeach
								</select>
								<span style="color: red">{{ $errors->first('package_for') }}</span>
							</div>
						</div> 

						<div class="form-group">
							<label for="period" class="col-sm-2 control-label">Period for <span style="color:red">*</span></label>
							<div class="col-sm-9">
								<select class="form-control" name="period" id="period" required>
									<option value="" disabled {{ is_null($model->period) ? 'selected' : '' }}>Choose one</option>
									<option value="Month" {{ $model->period == "Month" ? 'selected' : '' }}>Month</option>
									<option value="3 Months" {{ $model->period == "3 Months" ? 'selected' : '' }}>3 Months</option>
									<option value="6 Months" {{ $model->period == "6 Months" ? 'selected' : '' }}>6 Months</option>
									<option value="Year" {{ $model->period == "Year" ? 'selected' : '' }}>Year</option>
								</select>
								<span style="color: red">{{ $errors->first('period') }}</span>
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-2 control-label">Price <span style="color:red">*</span></label>
							<div class="col-sm-9">
								<input type="text" autocomplete="off" class="form-control" name="price" value="{{$model->price}}" placeholder="Enter package price" required>
								<span style="color: red">{{ $errors->first('price') }}</span>
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-2 control-label">Description <span style="color: red">*</span></label>
							<div class="col-sm-9">
								<textarea class="form-control texteditor" name="description" style="height:200px;" placeholder="Enter description">{!! $model->description !!}</textarea>
								<span style="color: red">{{ $errors->first('description') }}</span>
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-2 control-label">Status</label>
							<div class="col-sm-9">
								<select name="status" class="form-control" id="">
									<option value="1" {{ $model->status==1?'selected':'' }}>Active</option>
									<option value="0" {{ $model->status==0?'selected':'' }}>In-Active</option>
								</select>
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-2 control-label"></label>
							<div class="col-sm-6">
								<button type="submit" class="btn btn-success pull-left">Submit</button>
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
		if ($(".texteditor").length > 0) {
			tinymce.init({
				selector: "textarea.texteditor",
				theme: "modern",
				height: 150,
				plugins: [
					"advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
					"searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
					"save table contextmenu directionality emoticons template paste textcolor"
				],
				toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | print preview media fullpage | forecolor backcolor emoticons",
				setup: function(editor) {
					// Real-time validation
					editor.on('change keyup blur paste', function() {
						var content = editor.getContent();
						var plainText = content.replace(/<[^>]*>/g, '').trim();
						
						// Remove existing error message
						$('textarea[name="description"]').siblings('span[style*="color: red"]').remove();
						
						// Show error if empty
						if (!plainText || plainText === '') {
							$('textarea[name="description"]').after('<span style="color: red">Description is required!</span>');
						}
					});
				}
			});
		}

		// Custom form validation for TinyMCE
		$('#regform').on('submit', function(e) {
			// Get TinyMCE content directly
			var editor = tinymce.get('description');
			var content = '';
			
			if (editor) {
				content = editor.getContent();
			}
			
			// Remove HTML tags and check if content is empty
			var plainText = content.replace(/<[^>]*>/g, '').trim();
			
			if (!plainText || plainText === '') {
				e.preventDefault();
				
				// Show error message below the description field
				var errorSpan = $('textarea[name="description"]').siblings('span[style*="color: red"]');
				if (errorSpan.length === 0) {
					$('textarea[name="description"]').after('<span style="color: red">Description is required!</span>');
				} else {
					errorSpan.text('Description is required!');
				}
				
				// Focus the TinyMCE editor
				if (editor) {
					editor.focus();
				}
				
				// Also show alert for immediate feedback
				//alert('Please fill in the Description field before submitting.');
				
				return false;
			} else {
				// Remove error message if content exists
				$('textarea[name="description"]').siblings('span[style*="color: red"]').remove();
			}
		});
	});
</script>

@endpush