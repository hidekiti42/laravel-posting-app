<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>投稿編集</title>
</head>
<body>
  <header>
      <nav>
          <a href="{{ route('posts.index') }}">投稿アプリ</a>
      <ul>
        <li>
          <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">ログアウト</a>
          <form id="logout-form" action="{{ route(logout) }}" method="POST">
          @csrf
        </form>
        </li>
      </ul>
    </nav>
  </header>

  <main>
    <h1>投稿編集</h1>

    @if ($errors->any())
    <ul>
      @foreach($errors->all() as $error)
      <li>{{ $error }}</li>
      @endforeach
    </ul>
    @endif

    <a href="{{ route('posts.index') }}">&lt; 戻る</a>

    <form action="{{ route('posts.update', $post) }}" method="POST">
    @csrf
    @method('PATCH')
    <div>
      <label for="title">本文</label>
      <textarea id="title" name="title">{{ old('title', $post->title) }}</textarea>
    </div>
    <div>
      <label for="content">本文</label>
      <textarea id="content" name="content">{{ old('title', $post->content) }}</textarea>
    </div>
  </form>
  </main>

  <footer>
      <p>&copy; 投稿アプリ All rights reserved.</p>
  </footer>
</body>

</html>