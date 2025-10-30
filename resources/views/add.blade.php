<x-header title="Add Todo"/>
    <x-body>
<form action="{{route('add.todo')}}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" class="form-control" id="title" name="title" required>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <input type="text" class="form-control" id="description" name="description">              
    </div>
    
    <button type="submit" class="btn btn-primary" >Add Todo</button>
</form>
    </x-body>
<x-footer/>