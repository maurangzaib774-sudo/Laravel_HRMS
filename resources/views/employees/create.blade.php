@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h1 class="card-title">Create Employee</h1>
        </div>
        <div class="card-body">
            <form action="{{ route('employees.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="first_name" class="form-label">First Name:</label>
                    <input type="text" name="first_name" id="first_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="last_name" class="form-label">Last Name:</label>
                    <input type="text" name="last_name" id="last_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email:</label>
                    <input type="email" name="email" id="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="department_id" class="form-label">Department:</label>
                    <select name="department_id" id="department_id" class="form-select" required>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Skills:</label>
                    <div id="skills-container">
                        <!-- Skills will be added here -->
                    </div>
                    <button type="button" id="add-skill" class="btn btn-secondary btn-sm">Add Skill</button>
                </div>

                <button type="submit" class="btn btn-primary">Create</button>
            </form>
        </div>
    </div>
</div>

<script type="text/template" id="skill-template">
<div class="input-group mb-2">
    <select name="skills[]" class="form-select">
        @foreach($skills as $skill)
            <option value="{{ $skill->id }}">{{ $skill->name }}</option>
        @endforeach
    </select>
    <button type="button" class="btn btn-outline-danger remove-skill">Remove</button>
</div>
</script>


@endsection

@section('add_scripts')
<script>
$(document).ready(function() {
    $('#add-skill').click(function() {
        var template = $('#skill-template').html();
        $('#skills-container').append(template);
    });

    $(document).on('click', '.remove-skill', function() {
        $(this).parent().remove();
    });

    $('#email').blur(function() {
        var email = $(this).val();
        if (email) {
            $.post('/check-email', {email: email, _token: '{{ csrf_token() }}'}, function(data) {
                if (!data.unique) {
                    alert('Email already exists');
                }
            });
        }
    });
});
</script>
@endsection