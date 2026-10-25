<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>Référence</th>
                <th>Client</th>
                <th>Mode</th>
                <th>Créneau</th>
                <th>Statut</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td><a href="{{ route('admin.orders.show', $order) }}"><strong>{{ $order->reference }}</strong></a><br>
                        <small class="muted">{{ $order->created_at->format('d/m H:i') }}</small></td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->mode === 'livraison' ? 'Livraison' : 'À emporter' }}</td>
                    <td>{{ $order->pickup_time }}</td>
                    <td><span class="badge {{ $order->status->badge() }}">{{ $order->status->label() }}</span></td>
                    <td class="right">{{ format_price($order->total) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="center muted">Aucune commande.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
