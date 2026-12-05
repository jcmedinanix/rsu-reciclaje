{!! Form::open(['route' => 'contracts.store', 'class' => 'ajax-form']) !!}
    @include('admin.contracts.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}