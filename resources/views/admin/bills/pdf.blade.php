<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $bill->id }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
            color: #333;
            font-size: 14px;
            line-height: inherit;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, .15);
        }
        .invoice-box table {
            width: 100%;
            line-height: inherit;
            text-align: left;
            border-collapse: collapse;
        }
        .invoice-box table td {
            padding: 5px;
            vertical-align: top;
        }
        .invoice-box table tr.top table td {
            padding-bottom: 20px;
        }
        .invoice-box table tr.top table td.title {
            font-size: 30px;
            line-height: 40px;
            color: #333;
        }
        .invoice-box table tr.information table td {
            padding-bottom: 40px;
        }
        .invoice-box table tr.heading td {
            background: #eee;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
        }
        .invoice-box table tr.details td {
            padding-bottom: 20px;
        }
        .invoice-box table tr.item td{
            border-bottom: 1px solid #eee;
        }
        .invoice-box table tr.item.last td {
            border-bottom: none;
        }
        .invoice-box table tr.total td:nth-child(2) {
            border-top: 2px solid #eee;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table cellpadding="0" cellspacing="0">
            <tr class="top">
                <td colspan="2">
                    <table>
                        <tr>
                            <td class="title">
                                <h2>{{ config('app.name', 'SocietyPWA') }}</h2>
                            </td>
                            <td class="text-right">
                                <strong>Invoice #:</strong> {{ $bill->id }}<br>
                                <strong>Generated:</strong> {{ $bill->created_at->format('d M Y') }}<br>
                                <strong>Due Date:</strong> {{ $bill->due_date->format('d M Y') }}<br>
                                <strong>Status:</strong> {{ $bill->status }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr class="information">
                <td colspan="2">
                    <table>
                        <tr>
                            <td>
                                <strong>From:</strong><br>
                                {{ $bill->flat->wing->society->name ?? 'Society Admin' }}<br>
                                {{ $bill->flat->wing->society->address ?? 'Address Not Provided' }}<br>
                                Reg No: {{ $bill->flat->wing->society->registration_number ?? 'N/A' }}
                            </td>
                            <td class="text-right">
                                <strong>To:</strong><br>
                                {{ $bill->flat->user ? $bill->flat->user->name : 'Owner / Resident' }}<br>
                                Wing {{ $bill->flat->wing->name ?? '' }}, Flat {{ $bill->flat->flat_number }}<br>
                                {{ $bill->flat->user ? $bill->flat->user->email : '' }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr>
                <td colspan="2" style="background: #fdfdfd; padding: 10px; border: 1px solid #eee; margin-bottom: 20px;">
                    <strong>Billing Month:</strong> {{ $bill->billing_month->format('F Y') }}
                </td>
            </tr>

            <tr class="heading">
                <td>Item Description</td>
                <td class="text-right">Amount (INR)</td>
            </tr>

            @foreach($bill->billItems as $item)
            <tr class="item {{ $loop->last ? 'last' : '' }}">
                <td>{{ $item->item_name }}</td>
                <td class="text-right">{{ number_format($item->amount, 2) }}</td>
            </tr>
            @endforeach

            <tr class="total">
                <td></td>
                <td class="text-right">Total: ₹{{ number_format($bill->total_amount, 2) }}</td>
            </tr>
        </table>
        
        <div style="margin-top: 50px; text-align: center; color: #777; font-size: 12px;">
            <p>This is a computer-generated invoice and does not require a physical signature.</p>
            <p>Please pay before the due date to avoid late payment charges of 2%.</p>
        </div>
    </div>
</body>
</html>
