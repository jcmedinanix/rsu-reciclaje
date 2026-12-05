{!! Form::model($timetable, [
    'route' => ['timetables.update', $timetable->id],
    'method' => 'PUT',
    'class' => 'ajax-form',
]) !!}
    @include('admin.timetables.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}