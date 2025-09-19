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
<script>
    //delete record
    $('.delete').on('click', function() {
        var id = $(this).attr('data-slug');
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
                            $('#id-' + id).hide();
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
</script>
