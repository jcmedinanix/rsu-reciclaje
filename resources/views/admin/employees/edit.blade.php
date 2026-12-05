{!! Form::model($employee, [
    'route' => ['employees.update', $employee->id],
    'method' => 'PUT',
    'files' => true,
    'class' => 'ajax-form',
]) !!}
    @include('admin.employees.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}