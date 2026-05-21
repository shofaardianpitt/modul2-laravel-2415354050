<!DOCTYPE html>
<html>
<head>
    <title>ERP Dashboard</title>
</head>
<body>

<h1>ERP Dashboard</h1>

<h2>Daftar Product</h2>

<ul>
@foreach($products as $product)
    <li>
        {{ $product['name'] }}
        - Stock:
        {{ $product['stock'] }}
    </li>
@endforeach
</ul>

<h2>Daftar Customer</h2>

<ul>
@foreach($customers as $customer)
    <li>
        {{ $customer['name'] }}
        -
        {{ $customer['city'] }}
    </li>
@endforeach
</ul>

<h2>Daftar Transaksi</h2>

<ul>
@foreach($transactions as $transaction)
    <li>
        Invoice:
        {{ $transaction['invoice'] }}

        |

        Customer:
        {{ $transaction['customer'] }}

        |

        Total:
        Rp {{ number_format($transaction['total']) }}
    </li>
@endforeach
</ul>

</body>
</html>