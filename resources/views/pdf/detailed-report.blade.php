@extends('pdf.layout')

@section('page-content')
    <h4>DETAILED SALES REPORT</h4>
    <table class="table">
        <thead>
        <tr>
            <th style="width: 10px">#</th>
            <th>Date</th>
            <th>Client</th>
            <th>Product</th>
            <th>User</th>
            <th colspan="3">Quantity</th>
            <th colspan="3">Amount</th>
        </tr>
        <tr>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th title="Quantity Ordered">ORD</th>
            <th title="Quantity Collected">COL</th>
            <th title="Quantity Uncollected">BAL</th>
            <th>Payable</th>
            <th>Paid</th>
            <th>Balance</th>
        </tr>
        </thead>
        <tbody>
        @foreach($rows as $row)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $row['date'] }}</td>
            <td>{{ $row['client'] }}</td>
            <td>{{ $row['product'] }}</td>
            <td>{{ $row['user'] }}</td>
            <td class="text-right q-pr-md">{{ number_format($row['quantity']['order'] ?? 0) }}</td>
            <td class="text-right q-pr-md">{{ number_format($row['quantity']['collected'] ?? 0) }}</td>
            <td class="text-right q-pr-md">{{ number_format($row['quantity']['balance'] ?? 0) }}</td>
            <td class="text-right q-pr-md">{{ number_format($row['amount']['payable'] ?? 0, 2) }}</td>
            <td class="text-right q-pr-md">{{ number_format($row['amount']['paid'] ?? 0, 2) }}</td>
            <td class="text-right q-pr-md">{{ number_format($row['amount']['balance'] ?? 0, 2) }}</td>
        </tr>
        @endforeach
        <tr class="text-weight-bolder">
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td class="text-right q-pr-md">{{ number_format($total_qty['order'] ?? 0) }}</td>
            <td class="text-right q-pr-md">{{ number_format($total_qty['collected'] ?? 0)}}</td>
            <td class="text-right q-pr-md">{{ number_format($total_qty['balance'] ?? 0)}}</td>
            <td class="text-right q-pr-md">{{ number_format($total_amt['payable'] ?? 0, 2) }}</td>
            <td class="text-right q-pr-md">{{ number_format($total_amt['paid'] ?? 0, 2) }}</td>
            <td class="text-right q-pr-md">{{ number_format($total_amt['balance'] ?? 0, 2) }}</td>
        </tr>
        </tbody>
    </table>
@endsection()
