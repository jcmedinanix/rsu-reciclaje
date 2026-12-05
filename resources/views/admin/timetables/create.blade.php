{!! Form::open(['route' => ['maintenances.timetables.store', $maintenance->id], 'class' => 'ajax-form']) !!}
    @include('admin.timetables.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}