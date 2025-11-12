@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">

<!-- FlatpickrのCSSとJS読み込み -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
@endsection

@section('content')
<div class="admin__content">
    <div class="admin__heading">
        <div class="admin__title">
            <h2>Admin</h2>
        </div>
        <div class="search__row">
            <form class="search-form" action="/search" method="get">
                @csrf
                <div class="search-form__item">
                    <input class="search-form__item-input" type="text" name="keyword" placeholder="名前やメールアドレスを入力してください" value="{{ old('keyword') }}" />
                    <select class="search-form__item-select" name="gender">
                        <option value="">性別</option>
                        <option value="1">男性</option>
                        <option value="2">女性</option>
                        <option value="3">その他</option>
                    </select>
                    <select class="search-form__item-select" name="category_id">
                        <option value="">お問い合わせの種類</option>
                        @foreach ($categories as $category)
                        <option value="{{ $category['id'] }}">{{ $category['content'] }}</option>
                        @endforeach
                    </select>
                    <input class="search-form__item-date" type="text" id="date" name="date" placeholder="年/月/日">
                    <script>
                        flatpickr("#date", {
                            dateFormat: "Y-m-d",
                            locale: "ja"
                        });
                    </script>
                </div>
                <div class="search-form__button">
                    <button class="search-form__button-submit" type="submit">検索</button>
                </div>
            </form>
            <form class="reset-form" action="/reset" method="get">
                <div class="reset-form__button">
                    <button class="search-form__button-reset" type="submit">リセット</button>
                </div>
            </form>
        </div>
        <div class="export_paginate">
            <a class="export__button" href="/export">エクスポート</a>
            <!-- <form class="export" action="/admin/export" method="get">
                <input type="hidden" name="keyword" value="{{ request('keyword') }}">
                <input type="hidden" name="gender" value="{{ request('gender') }}">
                <input type="hidden" name="date" value="{{ request('date') }}">
                <button class="export__button type="submit">エクスポート</button>
            </form> -->

            <!-- ページネーション -->
            <div class="paginate">
                {{ $contacts->links() }}
            </div>
        </div>
    </div>
    <div class="admin-table">
        <table class="admin-table__inner">
            <tr class="admin-table__row">
                <th class="admin-tabel__header">お名前</th>
                <th class="admin-tabel__header">性別</th>
                <th class="admin-tabel__header">メールアドレス</th>
                <th class="admin-tabel__header">お問い合わせの種類</th>
                <th></th>
            </tr>
            @foreach($contacts as $contact)
            <tr class="admin-table__row-tr">
                <td class="admin-table__row-td">{{ $contact['name'] }}</td>
                <td class="admin-table__row-td">{{ $contact['gender_str'] }}</td>
                <td class="admin-table__row-td">{{ $contact['email'] }}</td>
                <td class="admin-table__row-td">{{ $contact['category_str'] }}</td>
                <td class="admin-table__row-td">
                    <button class="detail-button" data-id="{{ $contact->id }}">詳細</button>
                </td>
            </tr>
            @endforeach
        </table>
    </div>

    <!-- モーダル -->
    <div id="detail-modal" class="modal-overlay" style="display:none;">
        <div class="modal-box">
            <button class="close-modal" id="close-modal">×</button>

            <div class="modal-content">
                <!-- <p><strong>お名前：</strong><span id="detail-name"></span></p>
                <p><strong>性別：</strong><span id="detail-gender"></span></p>
                <p><strong>メールアドレス：</strong><span id="detail-email"></span></p>
                <p><strong>電話番号：</strong><span id="detail-tel"></span></p>
                <p><strong>住所：</strong><span id="detail-address"></span></p>
                <p><strong>建物名：</strong><span id="detail-building"></span></p>
                <p><strong>お問い合わせの種類：</strong><span id="detail-category"></span></p>
                <p><strong>お問い合わせの内容：</strong><span id="detail-detail"></span></p> -->
                <table class="confirm-table__inner">
                    <tr class="confirm-table__row">
                        <th class="confirm-tabel__header">お名前</th>
                        <td class="confirm-tabel__text">
                            <p id="detail-name"></p>
                        </td>
                    </tr>
                    <tr class="confirm-table__row">
                        <th class="confirm-tabel__header">性別</th>
                        <td class="confirm-tabel__text">
                            <p id="detail-gender"></p>
                        </td>
                    </tr>
                    <tr class="confirm-table__row">
                        <th class="confirm-tabel__header">メールアドレス</th>
                        <td class="confirm-tabel__text">
                            <p id="detail-email"></p>
                        </td>
                    </tr>
                    <tr class="confirm-table__row">
                        <th class="confirm-tabel__header">電話番号</th>
                        <td class="confirm-tabel__text">
                            <p id="detail-tel"></p>
                        </td>
                    </tr>
                    <tr class="confirm-table__row">
                        <th class="confirm-tabel__header">住所</th>
                        <td class="confirm-tabel__text">
                            <p id="detail-address"></p>
                        </td>
                    </tr>
                    <tr class="confirm-table__row">
                        <th class="confirm-tabel__header">建物名</th>
                        <td class="confirm-tabel__text">
                            <p id="detail-building"></p>
                        </td>
                    </tr>
                    <tr class="confirm-table__row">
                        <th class="confirm-tabel__header">お問い合わせの種類</th>
                        <td class="confirm-tabel__text">
                            <p id="detail-category"></p>
                        </td>
                    </tr>
                    <tr class="confirm-table__row">
                        <th class="confirm-tabel__header">お問い合わせの内容</th>
                        <td class="confirm-tabel__text">
                            <p id="detail-detail"></p>
                        </td>
                    </tr>
                </table>
            </div>

            <form id="delete-form" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="delete-btn">削除</button>
            </form>
        </div>
    </div>
    <script>
        document.querySelectorAll('.detail-button').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;

                fetch(`/admin/${id}`)
                    .then(res => res.json())
                    .then(data => {
                        document.getElementById('detail-name').innerText = data.last_name + ' ' + data.first_name;
                        
                        let genderText = {1: '男性', 2: '女性', 3: 'その他'}[data.gender] ?? '';
                        document.getElementById('detail-gender').innerText = genderText;

                        document.getElementById('detail-email').innerText = data.email;
                        document.getElementById('detail-tel').innerText = data.tel;
                        document.getElementById('detail-address').innerText = data.address;
                        document.getElementById('detail-building').innerText = data.building;

                        let categoryText = {
                            1: '商品のお届けについて',
                            2: '商品の交換について',
                            3: '商品トラブル',
                            4: 'ショップへのお問い合わせ',
                            5: 'その他'
                        }[data.category_id] ?? '';
                        document.getElementById('detail-category').innerText = categoryText;

                        document.getElementById('detail-detail').innerText = data.detail;

                        document.getElementById('delete-form').action = `/delete/${id}`;

                        document.getElementById('detail-modal').style.display = 'flex';
                    });
            });
        });

        // ✕ボタン閉じる
        document.getElementById('close-modal').addEventListener('click', () => {
            document.getElementById('detail-modal').style.display = 'none';
        });
    </script>
</div>
@endsection