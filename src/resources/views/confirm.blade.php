@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
@endsection

@section('content')
<div class="confirm__content">
    <div class="confirm__heading">
        <h2>Confirm</h2>
    </div>
    <form class="form" action="/thanks" method="post">
        @csrf
        <div class="confirm-table">
            <table class="confirm-table__inner">
                <tr class="confirm-table__row">
                    <th class="confirm-tabel__header">お名前</th>
                    <td class="confirm-tabel__text">
                        <input type="text" name="name" value="{{ $contact['name'] }}" readonly>
                        <input type="hidden" name="last_name" value="{{ $contact['last_name'] }}">
                        <input type="hidden" name="first_name" value="{{ $contact['first_name'] }}">
                    </td>
                </tr>
                <tr class="confirm-table__row">
                    <th class="confirm-tabel__header">性別</th>
                    <td class="confirm-tabel__text">
                        <input type="text" name="gender_str" value="{{ $contact['gender_str'] }}" readonly>
                        <input type="hidden" name="gender" value="{{ $contact['gender'] }}">
                    </td>
                </tr>
                <tr class="confirm-table__row">
                    <th class="confirm-tabel__header">メールアドレス</th>
                    <td class="confirm-tabel__text">
                        <input type="text" name="email" value="{{ $contact['email'] }}" readonly>
                    </td>
                </tr>
                <tr class="confirm-table__row">
                    <th class="confirm-tabel__header">電話番号</th>
                    <td class="confirm-tabel__text">
                        <input type="text" name="tel" value="{{ $contact['tel'] }}" readonly>
                    </td>
                </tr>
                <tr class="confirm-table__row">
                    <th class="confirm-tabel__header">住所</th>
                    <td class="confirm-tabel__text">
                        <input type="text" name="address" value="{{ $contact['address'] }}" readonly>
                    </td>
                </tr>
                <tr class="confirm-table__row">
                    <th class="confirm-tabel__header">建物名</th>
                    <td class="confirm-tabel__text">
                        <input type="text" name="building" value="{{ $contact['building'] }}" readonly>
                    </td>
                </tr>
                <tr class="confirm-table__row">
                    <th class="confirm-tabel__header">お問い合わせの種類</th>
                    <td class="confirm-tabel__text">
                        <input type="text" name="category_str" value="{{ $contact['category_str'] }}" readonly>
                        <input type="hidden" name="category_id" value="{{ $contact['category_id'] }}">
                    </td>
                </tr>
                <tr class="confirm-table__row">
                    <th class="confirm-tabel__header">お問い合わせの内容</th>
                    <td class="confirm-tabel__text">
                        <input class="confirm-tabel__textarea" type="text" name="detail" value="{{ $contact['detail'] }}" readonly>
                    </td>
                </tr>
            </table>
        </div>
        <div class="form__button">
            <button class="form__button-submit" type="submit">送信</button>
            <a class="form__button-correction" href="/">修正</a>
        </div>
    </form>
</div>
@endsection