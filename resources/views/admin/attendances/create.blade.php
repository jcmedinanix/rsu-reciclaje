{!! Form::open(['route' => 'attendances.store', 'class' => 'ajax-form']) !!}
    @include('admin.attendances.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}