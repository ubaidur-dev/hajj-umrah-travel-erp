@extends('layouts.app')
@section('title', 'Customers')
@section('content')
<div class="card">
  <div class="card-h">
    <form data-auto class="flex flex-wrap items-end gap-2"><input name="q" value="{{ request('q') }}" placeholder="Search name, mobile, CNIC, passport…" class="inp w-72" data-suggest="customers" autocomplete="off" spellcheck="false"><select name="city" class="inp w-44"><option value="">All cities</option>@foreach($cities as $c)<option value="{{ $c }}" @selected(request('city')==$c)>{{ $c }}</option>@endforeach</select><button type="button" data-reset hidden class="btn btn-light !text-red-600 hover:!bg-red-50 pb-2 self-end">✕ Clear</button></form>
    <div class="flex gap-2">@if(auth()->user()->isManager())<a href="{{ route('customers.import') }}" class="btn btn-light">Import</a>@endif<a href="{{ route('customers.create') }}" class="btn btn-primary">+ Add Customer</a></div>
  </div>
  <div data-live>
  <div class="overflow-x-auto"><table class="tbl">
    <thead><tr><th>Name</th><th>Phone</th><th>City</th><th>Passport</th><th>Bookings</th><th></th></tr></thead>
    <tbody>@forelse($customers as $c)
      <tr><td><a class="font-medium text-brand-700" href="{{ route('customers.show', $c) }}">{{ $c->name }}</a></td><td>{{ $c->phone }}</td><td>{{ $c->city }}</td><td>{{ $c->passport_no }}</td><td>{{ $c->bookings_count }}</td>
      <td class="text-right"><a class="btn btn-light btn-sm" href="{{ route('customers.edit', $c) }}">Edit</a></td></tr>
    @empty <tr><td colspan="6" class="text-center text-slate-500 py-8">No customers found.</td></tr> @endforelse</tbody>
  </table></div>
  <div class="card-b">{{ $customers->links() }}</div>
  </div>
</div>
@endsection
