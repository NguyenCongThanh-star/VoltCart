{{-- Lock / unlock button for one customer (Q-09). Expects $customer. --}}
<form action="{{ route('admin.customers.status', $customer) }}" method="POST"
      onsubmit="return confirm('{{ $customer->isLocked() ? 'Mở khoá tài khoản này?' : 'Khoá tài khoản này? Khách sẽ không đăng nhập được.' }}')">
    @csrf
    @method('PATCH')
    @if ($customer->isLocked())
        <button type="submit" class="btn btn-primary btn-sm">Mở khoá</button>
    @else
        <button type="submit" class="btn btn-danger btn-sm">Khoá</button>
    @endif
</form>
