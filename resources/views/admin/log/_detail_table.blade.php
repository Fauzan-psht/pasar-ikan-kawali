@if(count($entries) > 0)
    <div class="activity-log-detail-box">
        <table class="table table-sm activity-log-table mb-0">
            <tbody>
                @foreach($entries as $entry)
                <tr class="{{ in_array($entry['key'], $highlightKeys ?? [], true) || ($highlightAll ?? false) ? 'is-changed' : '' }}">
                    <th>{{ $entry['label'] }}</th>
                    <td>
                        @if($entry['image_url'])
                            <a href="{{ $entry['image_url'] }}" target="_blank" rel="noopener" class="d-inline-block" title="Buka gambar ukuran penuh">
                                <img src="{{ $entry['image_url'] }}" alt="{{ $entry['label'] }}" class="activity-log-image">
                            </a>
                        @elseif($entry['image_missing'])
                            <span class="activity-log-image-missing">
                                <i class="bi bi-image me-1"></i> Gambar tidak tersedia (sudah dihapus)
                            </span>
                        @else
                            {{ $entry['value'] }}
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@elseif(is_string($rawValue) && trim($rawValue) !== '')
    <pre class="activity-log-json">{{ $rawValue }}</pre>
@else
    <div class="activity-log-empty">
        <i class="bi bi-dash-circle me-1"></i> {{ $emptyText }}
    </div>
@endif
