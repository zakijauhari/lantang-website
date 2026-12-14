@extends('admin.layouts.app')
@section('heading', 'Pengaturan')

@section('content')
<div class="card">
    <div class="row" style="justify-content:space-between;margin-bottom:14px;">
        <div>
            <h2 style="margin:0;font-size:20px;">Pengaturan Situs</h2>
            <p class="muted" style="margin:6px 0 0;font-family:Arial,sans-serif;font-size:13px;">Mengedit nilai setting yang sudah ada di tabel <code>settings</code>. Tidak membuat struktur baru.</p>
        </div>
    </div>

    @if($settings->isEmpty())
        <p class="muted" style="font-family:Arial,sans-serif;">Belum ada baris pengaturan di database. (Database saat ini kosong dari data editorial/setting.)</p>
    @else
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            @method('PUT')
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Group</th><th>Key</th><th>Type</th><th>Value</th></tr></thead>
                    <tbody>
                    @foreach($settings as $i => $setting)
                        <tr>
                            <td>{{ $setting->group_name }}</td>
                            <td><strong>{{ $setting->key }}</strong>@if($setting->is_public)<div class="muted">public</div>@endif</td>
                            <td>{{ $setting->type }}</td>
                            <td>
                                <input type="hidden" name="settings[{{ $i }}][id]" value="{{ $setting->id }}">
                                <textarea class="textarea" name="settings[{{ $i }}][value]" rows="2" style="min-height:60px;">{{ old("settings.$i.value", $setting->value) }}</textarea>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="row" style="margin-top:14px;"><button class="btn btn-primary" type="submit">Simpan Pengaturan</button></div>
        </form>
    @endif
</div>
@endsection
