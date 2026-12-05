{!! Form::model($schedule, [
    'route' => ['schedules.update', $schedule->id],
    'method' => 'PUT',
    'class' => 'ajax-form',
]) !!}
    @include('admin.schedules.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}