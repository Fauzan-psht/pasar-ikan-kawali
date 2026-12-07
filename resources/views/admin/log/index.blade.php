@extends('layouts.dashboard')

@section('title', 'Log Aktivitas')
@section('page_title', 'Log Aktivitas Sistem')

@section('content')
<div class="panel">
    <div class="table-responsive">
        <table class="table table-custom align-middle w-100" id="activityLogsTable">
            <thead>
                <tr>
                    <th class="text-center row-number-heading">No.</th>
                    <th>Waktu</th>
                    <th>User</th>
                    <th>Aksi</th>
                    <th>Model Terkait</th>
                    <th>IP Address</th>
                    <th class="text-center">Detail</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                <tr>
                    <td class="text-center row-number">{{ $loop->iteration }}</td>
                    <td data-order="{{ $log->created_at->timestamp }}">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                    <td>
                        @if($log->user)
                            <strong>{{ $log->user->name }}</strong><br>
                            <small class="text-muted">{{ $log->user->role }}</small>
                        @else
                            <span class="text-muted">Sistem / Guest</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge-soft {{ $log->aksiBadgeClass() }}">{{ $log->aksi }}</span>
                    </td>
                    <td>
                        @if($log->model)
                            {{ class_basename($log->model) }} (ID: {{ $log->model_id }})
                        @else
                            -
                        @endif
                    </td>
                    <td><code>{{ $log->ip ?? '-' }}</code></td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#logDetail{{ $log->id }}" title="Lihat detail aktivitas" aria-label="Lihat detail aktivitas">
                            <i class="bi bi-eye"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@foreach($logs as $log)
@php
    $beforeEntries = $log->formatDetailEntries($log->before);
    $afterEntries = $log->formatDetailEntries($log->after);
    $changedKeys = collect($afterEntries)->pluck('key')->all();
@endphp
<div class="modal fade" id="logDetail{{ $log->id }}" tabindex="-1" aria-labelledby="logDetailTitle{{ $log->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logDetailTitle{{ $log->id }}">
                    <i class="bi bi-clock-history me-2 text-primary"></i>Detail Aktivitas
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="activity-log-meta mb-3">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <span class="badge-soft {{ $log->aksiBadgeClass() }}">{{ $log->aksi }}</span>
                        @if($log->model)
                            <span class="text-muted small">{{ class_basename($log->model) }} (ID: {{ $log->model_id }})</span>
                        @endif
                    </div>
                    <div class="small text-muted">
                        Oleh <strong class="text-body">{{ $log->user->name ?? 'Sistem / Guest' }}</strong>
                        pada {{ $log->created_at->format('d/m/Y H:i:s') }}
                        @if($log->ip)
                            &middot; IP: <code>{{ $log->ip }}</code>
                        @endif
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <h6 class="fw-bold mb-2">Data Sebelum</h6>
                        @include('admin.log._detail_table', [
                            'entries' => $beforeEntries,
                            'rawValue' => $log->before,
                            'highlightKeys' => $changedKeys,
                            'emptyText' => 'Tidak ada data sebelumnya.',
                        ])
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold mb-2">Data Sesudah / Input</h6>
                        @include('admin.log._detail_table', [
                            'entries' => $afterEntries,
                            'rawValue' => $log->after,
                            'highlightAll' => count($beforeEntries) > 0,
                            'emptyText' => 'Tidak ada data sesudah (data dihapus).',
                        ])
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i>Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (window.DataTable) {
        new window.DataTable('#activityLogsTable', {
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            order: [[1, 'desc']],
            columnDefs: [
                { targets: 0, orderable: false, searchable: false },
                { targets: 6, orderable: false, searchable: false },
            ],
            drawCallback: function () {
                const api = this.api();
                const pageInfo = api.page.info();

                api.rows({ page: 'current' }).nodes().each(function (row, rowIndex) {
                    $(row).find('td.row-number').text(pageInfo.start + rowIndex + 1);
                });
            },
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ aktivitas',
                infoEmpty: 'Menampilkan 0 aktivitas',
                infoFiltered: '(disaring dari _MAX_ total aktivitas)',
                zeroRecords: 'Log aktivitas tidak ditemukan.',
                emptyTable: 'Belum ada log aktivitas.',
                paginate: { previous: '‹', next: '›' }
            }
        });
    }
});
</script>
@endpush
