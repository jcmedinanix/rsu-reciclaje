{!! Form::open(['route' => 'usertypes.store', 'class' => 'ajax-form']) !!}
    @include('admin.usertypes.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}