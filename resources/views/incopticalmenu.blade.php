@if(hasMenuItemAccess('dashboard', 'hospital_dashboard'))
<li class="sidenav-item"><a href="/{{projectUrl()}}hospital-dashboard" class="sidenav-link"><div>Hospital Dashboard</div></a></li>
@endif
@if(hasSectionMenuAccess('optical'))
@if(hasMenuItemAccess('optical', 'optical_dashboard'))
<li class="sidenav-item"><a href="/{{projectUrl()}}optical-dashboard" class="sidenav-link"><div>Optical Dashboard</div></a></li>
@endif
@if(hasMenuItemAccess('optical', 'item_master'))
<li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('itemMaster','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Item Master</div></a></li>
@endif
@if(hasMenuItemAccess('optical', 'sale_bill'))
<li class="sidenav-item"><a href="javascript:void(0)" class="sidenav-link" onclick="openSaleBill()"><div>Sale Bill</div></a></li>
@endif
@if(hasMenuItemAccess('optical', 'make_order'))
<li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('makeOrder','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Make Order</div></a></li>
@endif
@if(hasMenuItemAccess('optical', 'completed_order'))
<li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('completedOrder','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Complete Order</div></a></li>
@endif
@if(hasMenuItemAccess('optical', 'delivery_orders'))
<li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('deliveryOrders','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Spect Ready For Deliver</div></a></li>
@endif
@if(hasMenuItemAccess('optical', 'receipt'))
<li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('opticalReceipt','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Receipt</div></a></li>
@endif

@php
    $opticalLedgerItems = ['stock_ledger', 'sale_ledger', 'daily_collection_report', 'outstanding_report', 'optical_sell_report', 'sale_report', 'glass_name_report'];
    $showOpticalLedger = false;
    foreach ($opticalLedgerItems as $ledgerItem) {
        if (hasMenuItemAccess('optical', $ledgerItem)) {
            $showOpticalLedger = true;
            break;
        }
    }
@endphp
@if($showOpticalLedger)
<li class="sidenav-item">
    <a href="javascript:" class="sidenav-link sidenav-toggle"><div>Ledger/Report</div></a>
    <ul class="sidenav-menu">
        @if(hasMenuItemAccess('optical', 'stock_ledger'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('opticalStockLedger','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Stock Ledger</div></a></li>
        @endif
        @if(hasMenuItemAccess('optical', 'sale_ledger'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('opticalSaleLedger','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Sale Ledger</div></a></li>
        @endif
        @if(hasMenuItemAccess('optical', 'daily_collection_report'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('opticalCollectionReport','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Daily Collection Report</div></a></li>
        @endif
        @if(hasMenuItemAccess('optical', 'outstanding_report'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('opticalOutstandingReport','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Outstanding Report</div></a></li>
        @endif
        @if(hasMenuItemAccess('optical', 'optical_sell_report'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('opticalSellReport','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Optical Sell Report</div></a></li>
        @endif
        @if(hasMenuItemAccess('optical', 'sale_report'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('opticalSaleReport','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Sale Report</div></a></li>
        @endif
        @if(hasMenuItemAccess('optical', 'glass_name_report'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('glassNameReport','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Glass Name Report</div></a></li>
        @endif
    </ul>
</li>
@endif
@endif

