<ul id="ui-id-1" tabindex="0" class="dropdown-menu" style="position: relative;display:block;width: auto;">
        @foreach($data as $row)
        <li><a href="javascript:void(0)" onclick="getRecords('{{$row->Treatment}}')">{{$row->Treatment}}</a></li>
        @endforeach
    </div>
</div>
