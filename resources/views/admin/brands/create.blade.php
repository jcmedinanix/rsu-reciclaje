{!! Form::open(['route' => 'brands.store', 'files' => true, 'class' => 'ajax-form']) !!}
    @include('admin.brands.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}