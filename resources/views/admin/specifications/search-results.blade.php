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
