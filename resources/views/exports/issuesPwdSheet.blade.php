<table>
    <thead>
        <tr>
            <th>District</th>
            <th>Tehsil</th>
            <th>Name</th>
            <th>CNIC</th>
            <th>Phone</th>
            <th>Beneficiary Status</th>
            <th>Issue</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $row)
            <tr>
                <td>{{ $row->district }}</td>
                <td>{{ $row->tehsil }}</td>
                <td>{{ $row->name }}</td>
                <td>{{ $row->cnic }}</td>
                <td>{{ $row->phone }}</td>
                <td>{{ $row->status }}</td>
                <td>{{ $row->issue }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
