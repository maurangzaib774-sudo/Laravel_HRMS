@foreach($employees as $employee)
<tr data-department-id="{{ $employee->department_id }}">
    <td>{{ $employee->first_name }} {{ $employee->last_name }}</td>
    <td>{{ $employee->email }}</td>
    <td>{{ optional($employee->department)->name }}</td>
    <td>{{ $employee->skills->pluck('name')->join(', ') }}</td>
    <td>
        <a class="btn btn-sm btn-secondary" href="{{ route('employees.show', $employee) }}">Show</a>
        <a class="btn btn-sm btn-primary" href="{{ route('employees.edit', $employee) }}">Edit</a>
        <form action="{{ route('employees.destroy', $employee) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger" type="submit">Delete</button>
        </form>
    </td>
</tr>
@endforeach
