<x-header/>
<x-body>
    <a href="{{route('view')}}" class="btn btn-primary">Add Todo</a>
    <table class="table">
        <thead class="dark">
            <tr>
                <th>SN</th>
                <th>Title</th>
                <th>Description</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($todos as $todo)
            <tr>
                <td> {{$todo->id}} </td>
                <td> {{$todo->title}} </td>
                <td> {{$todo->description}} </td>
                 <td>
                    @if($todo->is_completed)
                    <span class="badge bg-success">Completed</span>
                    @else
                    <span class="badge bg-warning text-dark">Not Completed</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('edit.todo', $todo->id) }}" class="btn btn-success btn-sm">Edit</a>
                   <form action="{{ route('delete.todo', $todo->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">                 
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</x-body>
<x-footer/> 

