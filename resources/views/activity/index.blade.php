<table>
	<tr>
		<th>Date</th>
		<th>Description</th>
		<th>Action</th>
	</tr>

	@foreach($logs as $key=> $value)
	<tr>
		<td>{{$log->causer->date}}</td>
		<td>{{$log->causer->description}}</td>
		<td><a href=""><i class="fa fa-eye">View</i></a></td>
	</tr>
	@endforeach
</table>