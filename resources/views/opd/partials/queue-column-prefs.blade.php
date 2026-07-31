<script type="text/javascript">
(function() {
    var QUEUE_COL_DEFAULTS = @json($queueGridPrefs ?? ['order' => [], 'widths' => []]);
    if (!QUEUE_COL_DEFAULTS.order || !QUEUE_COL_DEFAULTS.order.length) {
        QUEUE_COL_DEFAULTS = {
            order: ['idx', 'mrd', 'action', 'name', 'gen', 'cashless', 'time', 'refraction', 'type', 'amt', 'opto', 'cons', 'inv', 'dil', 'sort'],
            widths: {
                idx: 36, mrd: 62, action: 96, name: 155, gen: 56, cashless: 68, time: 66,
                refraction: 68, type: 46, amt: 84, opto: 50, cons: 76, inv: 96, dil: 108, sort: 1
            }
        };
    }

    window.queueColPrefs = {
        order: QUEUE_COL_DEFAULTS.order.slice(),
        widths: $.extend({}, QUEUE_COL_DEFAULTS.widths)
    };
    queueInjectWidthStyles(window.queueColPrefs.widths);

    var queueColSaveTimer = null;
    var queueColResizeState = null;

    function queueGetCurrentColumnOrder($table) {
        var order = [];
        $table.find('thead tr th[data-qcol]').each(function() {
            order.push(String($(this).data('qcol')));
        });
        return order;
    }

    function queueMoveColumnInOrder(order, fromKey, toKey) {
        var next = order.slice();
        var fromIdx = next.indexOf(fromKey);
        var toIdx = next.indexOf(toKey);
        if (fromIdx < 0 || toIdx < 0 || fromIdx === toIdx) {
            return next;
        }
        next.splice(fromIdx, 1);
        next.splice(toIdx, 0, fromKey);
        return next;
    }

    function queueReorderTableColumns($table, order) {
        if (!order || !order.length) {
            return;
        }

        var $theadRow = $table.find('thead tr').first();
        var thMap = {};
        $theadRow.children('th[data-qcol]').each(function() {
            thMap[String($(this).data('qcol'))] = $(this).detach();
        });
        order.forEach(function(key) {
            if (thMap[key]) {
                $theadRow.append(thMap[key]);
            }
        });
        $.each(thMap, function(key, $el) {
            if ($el && $el.parent().length === 0) {
                $theadRow.append($el);
            }
        });

        $table.find('tbody tr').each(function() {
            var $tr = $(this);
            var tdMap = {};
            $tr.children('td[data-qcol]').each(function() {
                tdMap[String($(this).data('qcol'))] = $(this).detach();
            });
            order.forEach(function(key) {
                if (tdMap[key]) {
                    $tr.append(tdMap[key]);
                }
            });
            $.each(tdMap, function(key, $el) {
                if ($el && $el.parent().length === 0) {
                    $tr.append($el);
                }
            });
        });
    }

    function queueSumColumnWidths(widths) {
        var total = 0;
        $.each(widths || {}, function(key, width) {
            if (key === 'sort') {
                return;
            }
            var w = parseInt(width, 10);
            if (w > 0) {
                total += w;
            }
        });
        return total;
    }

    function queueEnsureColgroup($table, widths) {
        $table.find('colgroup').remove();
        var $colgroup = $('<colgroup></colgroup>');
        $table.find('thead tr th[data-qcol]').each(function() {
            var key = String($(this).data('qcol'));
            var w = parseInt((widths || {})[key], 10);
            if (key === 'sort') {
                $colgroup.append('<col style="width:0">');
            } else if (w > 0) {
                $colgroup.append('<col style="width:' + w + 'px">');
            } else {
                $colgroup.append('<col>');
            }
        });
        $table.prepend($colgroup);
    }

    function queueApplyTableWidth($table, widths) {
        var total = queueSumColumnWidths(widths);
        if (total <= 0) {
            $table.removeClass('queue-has-custom-widths');
            $table.css({ width: '', minWidth: '', maxWidth: '' });
            return;
        }
        $table.addClass('queue-has-custom-widths');
        var px = total + 'px';
        $table.css({
            width: px,
            minWidth: px,
            maxWidth: 'none'
        });
    }

    function queueApplyColumnWidths($table, widths) {
        if (!widths) {
            return;
        }
        queueEnsureColgroup($table, widths);
        $.each(widths, function(key, width) {
            var w = parseInt(width, 10);
            if (!w || w <= 0 || key === 'sort') {
                return;
            }
            var px = w + 'px';
            $table.find('[data-qcol="' + key + '"]').css({
                width: px,
                minWidth: px,
                maxWidth: px
            });
        });
        queueApplyTableWidth($table, widths);
    }

    function queueInjectWidthStyles(widths) {
        var styleId = 'queue-col-width-styles';
        var css = '';
        var total = queueSumColumnWidths(widths);
        if (total > 0) {
            css += '#example.queue-opd-table.queue-has-custom-widths{'
                + 'width:' + total + 'px!important;'
                + 'min-width:' + total + 'px!important;'
                + 'max-width:none!important;'
                + '}';
        }
        $.each(widths || {}, function(key, width) {
            var w = parseInt(width, 10);
            if (!w || w <= 0 || key === 'sort') {
                return;
            }
            css += '#example.queue-opd-table [data-qcol="' + key + '"]{'
                + 'width:' + w + 'px!important;'
                + 'min-width:' + w + 'px!important;'
                + 'max-width:' + w + 'px!important;'
                + 'box-sizing:border-box!important;'
                + '}';
        });
        var $style = $('#' + styleId);
        if (!$style.length) {
            $style = $('<style id="' + styleId + '"></style>').appendTo('head');
        }
        $style.text(css);
    }

    function queueBuildWidthColumnDefs($table) {
        var sortIdx = queueGetSortColumnIndex($table);
        return [
            { targets: '_all', orderable: false, width: null },
            { targets: sortIdx, visible: false, searchable: false, orderable: false, width: '0px' }
        ];
    }

    function queueGetSortColumnIndex($table) {
        var index = 0;
        var found = -1;
        $table.find('thead tr th[data-qcol]').each(function() {
            if (String($(this).data('qcol')) === 'sort') {
                found = index;
                return false;
            }
            index++;
        });
        return found >= 0 ? found : 13;
    }

    function queueCollectColumnWidths($table) {
        var widths = {};
        $table.find('thead tr th[data-qcol]').each(function() {
            var key = String($(this).data('qcol'));
            if (key === 'sort') {
                return;
            }
            widths[key] = Math.round($(this).outerWidth());
        });
        return widths;
    }

    function queueReapplySavedWidths($table) {
        queueInjectWidthStyles(window.queueColPrefs.widths);
        queueApplyColumnWidths($table, window.queueColPrefs.widths);
    }

    function scheduleSaveQueueColPrefs() {
        if (queueColSaveTimer) {
            clearTimeout(queueColSaveTimer);
        }
        queueColSaveTimer = setTimeout(saveQueueColPrefs, 700);
    }

    function saveQueueColPrefs() {
        var $table = $('#custresult').find('table#example');
        if (!$table.length) {
            return;
        }
        var order = queueGetCurrentColumnOrder($table);
        var widths = queueCollectColumnWidths($table);
        window.queueColPrefs.order = order;
        window.queueColPrefs.widths = widths;

        $.ajax({
            url: "{{ url('saveQueueColumnPrefs') }}",
            method: 'POST',
            dataType: 'json',
            data: {
                _token: '{{ csrf_token() }}',
                ColumnOrder: JSON.stringify(order),
                ColumnWidths: JSON.stringify(widths)
            },
            success: function(res) {
                if (res && res.Status === 1) {
                    queueInjectWidthStyles(widths);
                }
            }
        });
    }

    function queueDestroyDataTable($table) {
        if (typeof $.fn.dataTable !== 'undefined' && $.fn.dataTable.isDataTable($table)) {
            $table.DataTable().destroy(false);
        }
    }

    function queueInitDataTable($table) {
        var sortIdx = queueGetSortColumnIndex($table);
        queueReapplySavedWidths($table);

        $table.DataTable({
            responsive: false,
            autoWidth: false,
            scrollX: false,
            stripeClasses: [],
            pageLength: 50,
            ordering: true,
            order: [[sortIdx, 'asc']],
            columnDefs: queueBuildWidthColumnDefs($table),
            initComplete: function() {
                queueReapplySavedWidths($table);
                setTimeout(function() {
                    queueReapplySavedWidths($table);
                }, 0);
            },
            drawCallback: function() {
                queueReapplySavedWidths($table);
                if (window.tickDilationQueueTimers) {
                    window.tickDilationQueueTimers();
                }
            }
        });

        if (!$table.parent().hasClass('queue-table-scroll-wrap')) {
            $table.wrap('<div class="queue-table-scroll-wrap"></div>');
        }
        if (window.tickDilationQueueTimers) {
            window.tickDilationQueueTimers();
        }
    }

    function queueBindColumnResize($table) {
        $table.off('mousedown.queueColResize', '.queue-col-resizer');
        $table.on('mousedown.queueColResize', '.queue-col-resizer', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var $th = $(this).closest('th[data-qcol]');
            var key = String($th.data('qcol'));
            if (!key || key === 'sort') {
                return;
            }
            queueColResizeState = {
                key: key,
                startX: e.pageX,
                startWidth: $th.outerWidth(),
                $table: $table
            };
            $('body').addClass('queue-col-resizing');
        });
    }

    function queueBindColumnDragDrop($table) {
        var $headers = $table.find('thead th.queue-col-header[data-qcol]').not('[data-qcol="sort"]');
        var dragKey = null;

        $headers.attr('draggable', true);
        $headers.off('.queueColDrag');

        $headers.on('dragstart.queueColDrag', function(e) {
            if ($(e.target).hasClass('queue-col-resizer')) {
                e.preventDefault();
                return false;
            }
            dragKey = String($(this).data('qcol'));
            $(this).addClass('dragging');
            if (e.originalEvent && e.originalEvent.dataTransfer) {
                e.originalEvent.dataTransfer.effectAllowed = 'move';
            }
        });

        $headers.on('dragend.queueColDrag', function() {
            $(this).removeClass('dragging');
            $headers.removeClass('drag-over');
            dragKey = null;
        });

        $headers.on('dragover.queueColDrag', function(e) {
            e.preventDefault();
            $(this).addClass('drag-over');
        });

        $headers.on('dragleave.queueColDrag', function() {
            $(this).removeClass('drag-over');
        });

        $headers.on('drop.queueColDrag', function(e) {
            e.preventDefault();
            var targetKey = String($(this).data('qcol'));
            $headers.removeClass('drag-over');
            if (!dragKey || !targetKey || dragKey === targetKey || targetKey === 'sort') {
                return;
            }

            var order = queueMoveColumnInOrder(queueGetCurrentColumnOrder($table), dragKey, targetKey);
            window.queueColPrefs.order = order;
            queueDestroyDataTable($table);
            queueReorderTableColumns($table, order);
            queueReapplySavedWidths($table);
            queueInitDataTable($table);
            queueBindColumnDragDrop($table);
            queueBindColumnResize($table);
            scheduleSaveQueueColPrefs();
        });
    }

    $(document).on('mousemove.queueColResize', function(e) {
        if (!queueColResizeState) {
            return;
        }
        var diff = e.pageX - queueColResizeState.startX;
        var newWidth = Math.min(Math.max(queueColResizeState.startWidth + diff, 40), 600);
        var key = queueColResizeState.key;
        window.queueColPrefs.widths[key] = newWidth;
        queueReapplySavedWidths(queueColResizeState.$table);
    });

    $(document).on('mouseup.queueColResize', function() {
        if (!queueColResizeState) {
            return;
        }
        queueColResizeState = null;
        $('body').removeClass('queue-col-resizing');
        scheduleSaveQueueColPrefs();
    });

    window.refreshQueueColPrefsFromServer = function(callback) {
        return $.ajax({
            url: "{{ url('getQueueColumnPrefs') }}",
            method: 'GET',
            dataType: 'json'
        }).done(function(res) {
            if (res && res.Status === 1) {
                if (res.ColumnOrder && res.ColumnOrder.length) {
                    window.queueColPrefs.order = res.ColumnOrder;
                }
                if (res.ColumnWidths && Object.keys(res.ColumnWidths).length) {
                    window.queueColPrefs.widths = res.ColumnWidths;
                }
                queueInjectWidthStyles(window.queueColPrefs.widths);
            }
        }).always(function() {
            if (typeof callback === 'function') {
                callback();
            }
        });
    };

    window.applyQueueColumnLayout = function($table) {
        if (!$table || !$table.length) {
            return;
        }
        $table.css('margin-bottom', '0');
        queueReorderTableColumns($table, window.queueColPrefs.order);
        queueReapplySavedWidths($table);
    };

    window.initQueueColumnControls = function($table) {
        if (!$table || !$table.length) {
            return;
        }
        queueBindColumnDragDrop($table);
        queueBindColumnResize($table);
    };

    window.initOpdQueueDilationTable = function() {
        var $t = $('#custresult').find('table#example');
        if (!$t.length) {
            return;
        }

        window.refreshQueueColPrefsFromServer(function() {
            queueDestroyDataTable($t);
            window.applyQueueColumnLayout($t);
            queueInitDataTable($t);
            window.initQueueColumnControls($t);
        });
    };

    window.queueColPrefsReady = window.refreshQueueColPrefsFromServer();
})();
</script>
<style>
    body.queue-col-resizing {
        cursor: col-resize !important;
        user-select: none !important;
    }
    .queue-table-scroll-wrap {
        overflow-x: auto;
        width: 100%;
    }
</style>
