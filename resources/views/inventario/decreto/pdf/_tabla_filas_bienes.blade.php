@if(count($filas) > 0)
    <table class="detalle" style="margin-top:2px;margin-bottom:2px;">
        <thead>
        <tr>
            <th style="width:38%">Bienes</th>
            <th style="width:14%">Estado</th>
            <th style="width:10%">Cantidad</th>
            <th style="width:38%">Observación</th>
        </tr>
        </thead>
        <tbody>
        @foreach($filas as $fila)
            <tr>
                <td>{{ $fila['bienes'] ?? '' }}</td>
                <td style="text-align:center;">{{ $fila['estado'] ?? '' }}</td>
                <td style="text-align:center;">{{ $fila['cantidad'] ?? '' }}</td>
                <td>{{ $fila['observacion'] ?? '' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif
