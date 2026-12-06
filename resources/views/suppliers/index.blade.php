@extends('layouts.app')
@section('page_title','Supplier Management')
@section('content')
<div class="card"><div style="display:flex;justify-content:space-between"><h3>Suppliers</h3><a class="btn btn-primary" href="{{ route('suppliers.create') }}">+ Add Supplier</a></div><div class="table-wrap"><table><tr><th>Name</th><th>Contact</th><th>Phone</th><th>Email</th><th>Status</th><th></th></tr>@foreach($suppliers as $s)<tr><td><b>{{ $s->name }}</b><div class="mini">{{ $s->address }}</div></td><td>{{ $s->contact_person }}</td><td>{{ $s->phone }}</td><td>{{ $s->email }}</td><td><span class="badge badge-ok">{{ strtoupper($s->status) }}</span></td><td><a class="btn btn-soft" href="{{ route('suppliers.edit',$s) }}">Edit</a></td></tr>@endforeach</table></div><br>{{ $suppliers->links() }}</div>
@endsection
