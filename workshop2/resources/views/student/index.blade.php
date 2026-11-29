<h1>Student List</h1>


<table>
   <th>
   <td>Name</td>
   <td>Email</td>
   <td>Phone</td>
   <td>Address</td>
   <td>Age</td>
   </th>


   @foreach($students as $student)
   <tr>
       <td>{{ $student->name }}</td>
       <td>{{ $student->email }}</td>
       <td>{{ $student->phone }}</td>
       <td>{{ $student->address }}</td>
       <td>{{ $student->age }}</td>
   </tr>
   @endforeach
</table>
