{!! Form::open(['route' => 'vacations.store', 'class' => 'ajax-form']) !!}
    @include('admin.vacations.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}