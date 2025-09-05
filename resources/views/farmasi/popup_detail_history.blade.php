@if (!empty($result['content'])) 
    @foreach($result['content'] as $key => $value) 
    <tr>
        <td> {{($key+1)}} </td>
        <td>{{$value['medicineName']}}</td>
        <td>{{ \Carbon\Carbon::parse($value['cdate'])->format('d-m-Y') }}</td>
        <td>{{$value['dimensionName']}}</td>
        <td>{{$value['qty']}}</td>  
    </tr>        
    @endforeach       
@else
    <tr class="text-center">
        <td colspan="5">Tidak ada data</td>
    </tr>
@endif


        				