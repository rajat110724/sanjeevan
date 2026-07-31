@if(!empty($DocSign))
<img src="{{ url('uploads/user-signs/' . $DocSign) }}" alt="" style="width:{{ (int) ($DocSignWidth ?? 130) }}px;height:{{ (int) ($DocSignHeight ?? 45) }}px;object-fit:contain;display:block;margin-left:auto;margin-bottom:3px;">
@endif
{{ $DocName }}<br>
