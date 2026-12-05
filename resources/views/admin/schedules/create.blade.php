{!! Form::open(['route' => 'schedules.store', 'class' => 'ajax-form']) !!}
    @include('admin.schedules.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}