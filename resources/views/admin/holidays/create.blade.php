{!! Form::open(['route' => 'holidays.store', 'class' => 'ajax-form']) !!}
    @include('admin.holidays.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}