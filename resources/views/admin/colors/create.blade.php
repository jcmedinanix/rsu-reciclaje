{!! Form::open(['route' => 'colors.store', 'class' => 'ajax-form']) !!}
    @include('admin.colors.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}