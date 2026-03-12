@extends('layout')

@section('content')
    <!-- 상단: 새 일기 쓰기 버튼 -->
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-xl font-semibold text-gray-700">내 일기 목록</h1>
        <a href="/create"
           class="bg-gradient-to-r from-sky-500 to-indigo-500 text-white px-5 py-2.5 rounded-xl text-sm font-medium shadow-md hover:shadow-lg hover:from-sky-600 hover:to-indigo-600 transition-all">
            + 새 일기 쓰기
        </a>
    </div>

    @if ($journals->count() > 0)
        <!-- 일기 카드 그리드 -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($journals as $journal)
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow p-5 flex flex-col justify-between">
                    <div>
                        <!-- 날짜 -->
                        <div class="text-xs text-gray-400 mb-3">
                            {{ $journal->date->format('Y년 m월 d일') }}
                        </div>

                        <!-- 날씨 & 기분 -->
                        <div class="flex items-center gap-3 mb-3">
                            <span class="bg-sky-50 px-3 py-1 rounded-full text-sm">
                                @switch($journal->weather)
                                    @case('sunny') ☀️ 맑음 @break
                                    @case('cloudy') ☁️ 흐림 @break
                                    @case('rainy') 🌧️ 비 @break
                                    @case('snowy') ❄️ 눈 @break
                                @endswitch
                            </span>
                            <span class="text-2xl">
                                @switch($journal->mood)
                                    @case('very-happy') 😁 @break
                                    @case('happy') 🙂 @break
                                    @case('neutral') 😐 @break
                                    @case('sad') 😔 @break
                                    @case('very-sad') 😢 @break
                                @endswitch
                            </span>
                        </div>

                        <!-- 메모 (100자까지) -->
                        @if ($journal->note)
                            <p class="text-gray-600 text-sm leading-relaxed">
                                {{ Str::limit($journal->note, 100) }}
                            </p>
                        @else
                            <p class="text-gray-300 text-sm italic">메모 없음</p>
                        @endif
                    </div>

                    <!-- 삭제 버튼 -->
                    <div class="mt-4 pt-3 border-t border-gray-100">
                        <form action="/{{ $journal->id }}" method="POST"
                              onsubmit="return confirm('정말 이 일기를 삭제하시겠습니까?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="text-red-400 hover:text-red-600 text-xs hover:bg-red-50 px-2 py-1 rounded-lg transition-colors">
                                삭제
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- 일기 없을 때 -->
        <div class="text-center py-20">
            <div class="text-6xl mb-4">📔</div>
            <p class="text-gray-400 text-lg mb-2">아직 작성한 일기가 없습니다</p>
            <p class="text-gray-300 text-sm mb-6">첫 번째 일기를 작성해보세요!</p>
            <a href="/create"
               class="inline-block bg-gradient-to-r from-sky-500 to-indigo-500 text-white px-6 py-2.5 rounded-xl text-sm font-medium shadow-md hover:shadow-lg transition-all">
                일기 쓰기
            </a>
        </div>
    @endif
@endsection
