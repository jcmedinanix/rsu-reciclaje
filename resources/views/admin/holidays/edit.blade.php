{!! Form::model($holiday, [
    'route' => ['holidays.update', $holiday->id],
    'method' => 'PUT',
    'class' => 'ajax-form',
]) !!}
    @include('admin.holidays.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}