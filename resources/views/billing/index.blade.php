<x-navdash></x-navdash>
<section>
    <div class="container" style="padding-top:75px;">
        <div class="row" style="margin-bottom: 35px;">
            <div class="col-12">
                <h3 class="text-center color-black HMS-B-font">Tagihan Anda</h3>
                <div id="data-billing"></div>
            </div>
        </div>
        
        <!-- Tabel untuk History Tagihan -->
        <div class="table-responsive text-center HMS-font table-borderless HMS-table-style">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Paket</th>
                        <th>Batas Pembayaran</th>
                        <th>Periode</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody class="HMS-font">
                    @if ($list_billing['status']['statusCode'] == '000')
                        @foreach ($list_billing['payload'] as $no => $row)
                            <tr>
                                <td class="text-center">{{ $no + 1 }}</td>
                                <td>{{ $row['serviceName'] }}</td>
                                <td class="text-center">{{ !empty($row['dueDatePayment']) ? date('d/m/Y', strtotime($row['dueDatePayment'])) : '-' }}</td>
                                <td class="text-center">{{ !empty($row['periode']) ? $row['periode'] : '-' }}</td>
                                <td>Rp {{ number_format($row['amount']) }}</td>
                                <td class="text-center">{{ $row['status'] }}</td>
                                <td class="text-center">
                                    @if (strtolower($row['status']) == 'non active')
                                        <a href="{{ route('billing.activate', $row['id']) }}" class="btn btn-success">Aktifkan</a>
                                    @elseif (strtolower($row['status']) == 'active')
                                        <a href="{{ route('billing.payment', $row['id']) }}" class="btn btn-primary">Bayar</a>
                                    @else
                                        <span>-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Tabel untuk Riwayat Tagihan -->
        <div class="row">
            <div class="col">
                <h3 class="text-center color-black HMS-B-font">Riwayat Tagihan Anda</h3>
                <div id="data-billing-history"></div>
                <div class="table-responsive text-center HMS-font table-borderless HMS-table-style">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Paket</th>
                                <th>Batas Pembayaran</th>
                                <th>Periode</th>
                                <th>Harga</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody class="HMS-font">
                            @if ($history_billing['status']['statusCode'] == '000')
                                @foreach ($history_billing['payload'] as $no => $row)
                                    <tr>
                                        <td class="text-center">{{ $no + 1 }}</td>
                                        <td>{{ $row['serviceName'] }}</td>
                                        <td class="text-center">{{ !empty($row['dueDatePayment']) ? date('d/m/Y', strtotime($row['dueDatePayment'])) : '-' }}</td>
                                        <td class="text-center">{{ !empty($row['periode']) ? $row['periode'] : '-' }}</td>
                                        <td>Rp {{ number_format($row['amount']) }}</td>
                                        <td class="text-center">{{ $row['status'] }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada data</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
