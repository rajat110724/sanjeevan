<ul id="ui-id-1" tabindex="0" class="dropdown-menu" style="position: relative;display:block;width: auto;">
        @foreach($data as $row)
        <li><a href="javascript:void(0)" onclick="selectliValue('{{$row->Name}}',{{$srno}})">{{$row->Name}}</a></li>
        @endforeach
    </div>
</div>
