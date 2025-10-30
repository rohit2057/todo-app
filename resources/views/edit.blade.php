<x-header title="edit"/>
<x-body>
 <form action="{{route('update', $todo->id )}}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group mb-3">
            <label for="title">Title</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ $todo->title }}">
        </div>
        <div class="form-group mb-3">
            <label for="description">Description</label>
            <input type="text" class="form-control" id="description" name="description" value="{{ $todo->description }}">              
        </div>  
        
        <button type="submit" class="btn btn-primary"> Update </button>
</form>
</x-body>

<x-footer/>