@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
<div class="contact-form__content">
    <div class="contact-form__heading">
        <h2>Contact</h2>
    </div>
    <div class="form__alert">
        @if($errors->any())
        <div class="form__alert--error">
            <ul>
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
    <form class="form" action="/confirm" method="post">
        @csrf
        <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">お名前</span>
                <span class="form__label--required">※</span>
            </div>
            <div class="form__group-content">
                <input class="form__input--last" type="text" name="last_name" placeholder="例:山田" value="{{ old('last_name') }}" />
                <input class="form__input--first" type="text" name="first_name" placeholder="例:太郎" value="{{ old('first_name') }}" />
            </div>
            <!-- <div class="form__error">
                @error('last_name')
                    {{ $message }}
                @enderror
                @error('first_name')
                    {{ $message }}
                @enderror
            </div> -->
        </div>
        <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">性別</span>
                <span class="form__label--required">※</span>
            </div>
            <div class="form__group-content--gender">
                <div class="form__input--ragio">
                    <label><input class="" type="radio" name="gender" value="1" />男性</label>
                </div>
                <div class="form__input--ragio">
                    <label><input class="" type="radio" name="gender" value="2" />女性</label>
                </div>
                <div class="form__input--ragio">
                    <label><input class="" type="radio" name="gender" value="3" />その他</label>
                </div>
            </div>
        </div>
        <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">メールアドレス</span>
                <span class="form__label--required">※</span>
            </div>
            <div class="form__group-content">
                <input class="form__input--text" type="email" name="email" placeholder="例:test@example.com" value="{{ old('email') }}" />
            </div>
        </div>
        <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">電話番号</span>
                <span class="form__label--required">※</span>
            </div>
            <div class="form__group-content">
                <input class="form__input--tel" type="tel" maxlength="5" name="tel_top" placeholder="080" value="{{ old('tel_top') }}" />
                <span>-</span>
                <input class="form__input--tel" type="tel" maxlength="5" name="tel_middle" placeholder="1234" value="{{ old('tel_middle') }}" />
                <span>-</span>
                <input class="form__input--tel" type="tel" maxlength="5" name="tel_bottom" placeholder="5678" value="{{ old('tel_bottom') }}" />
            </div>
        </div>
        <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">住所</span>
                <span class="form__label--required">※</span>
            </div>
            <div class="form__group-content">
                <input class="form__input--text" type="text" name="address" placeholder="例:東京都渋谷区千駄ヶ谷1-2-3" value="{{ old('address') }}" />
            </div>
        </div>
        <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">建物名</span>
            </div>
            <div class="form__group-content">
                <input class="form__input--text" type="text" name="building" placeholder="例:千駄ヶ谷マンション101" value="{{ old('building') }}" />
            </div>
        </div>
        <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">お問い合わせの種類</span>
                <span class="form__label--required">※</span>
            </div>
            <div class="form__group-content">
                <select class="form__item-select" name="category_id">
                    <option value="">選択してください</option>
                    @foreach ($categories as $category)
                    <option value="{{ $category['id'] }}">{{ $category['content'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">お問い合わせ内容</span>
                <span class="form__label--required">※</span>
            </div>
            <div class="form__group-content">
                <div class="form__input--textarea">
                    <textarea name="detail" placeholder="お問い合わせ内容をご記載ください">{{ old('detail') }}</textarea>
                </div>
            </div>
        </div>
        <div class="form__button">
            <button class="form__button-submit" type="submit">確認画面</button>
        </div>
    </form>
</div>
@endsection