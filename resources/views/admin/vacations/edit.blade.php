{!! Form::model($vacation, [
    'route' => ['vacations.update', $vacation->id],
    'method' => 'PUT',
    'class' => 'ajax-form',
]) !!}
    @include('admin.vacations.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}