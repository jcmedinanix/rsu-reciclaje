{!! Form::model($group, [
    'route' => ['staffgroups.update', $group->id],
    'method' => 'PUT',
    'class' => 'ajax-form',
]) !!}
    @include('admin.staffgroups.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}