@extends('layout')

@section('content')
    <div class="max-w-[600px] mx-auto">
        <h1 class="text-xl font-semibold text-gray-700 mb-6">새 일기 쓰기</h1>

        <form action="/store" method="POST" class="bg-white rounded-2xl shadow-sm p-6 space-y-6">
            @csrf

            <!-- 날짜 -->
            <div>
                <label for="date" class="block text-sm font-medium text-gray-700 mb-1">날짜</label>
                <input type="date" id="date" name="date" value="{{ old('date', date('Y-m-d')) }}"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400 focus:border-transparent">
                @error('date')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- 날씨 선택 -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">날씨</label>
                <div class="grid grid-cols-4 gap-3">
                    @foreach ([['sunny', '☀️', '맑음'], ['cloudy', '☁️', '흐림'], ['rainy', '🌧️', '비'], ['snowy', '❄️', '눈']] as [$value, $icon, $label])
                        <label class="cursor-pointer">
                            <input type="radio" name="weather" value="{{ $value }}" class="peer hidden"
                                   {{ old('weather') === $value ? 'checked' : '' }}>
                            <div class="flex flex-col items-center py-3 rounded-xl border-2 border-gray-100 peer-checked:border-sky-400 peer-checked:bg-sky-50 hover:bg-gray-50 transition-all">
                                <span class="text-2xl mb-1">{{ $icon }}</span>
                                <span class="text-xs text-gray-600">{{ $label }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('weather')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- 기분 선택 -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">기분</label>
                <div class="grid grid-cols-5 gap-3">
                    @foreach ([['very-happy', '😁', '최고'], ['happy', '🙂', '좋음'], ['neutral', '😐', '보통'], ['sad', '😔', '슬픔'], ['very-sad', '😢', '최악']] as [$value, $emoji, $label])
                        <label class="cursor-pointer">
                            <input type="radio" name="mood" value="{{ $value }}" class="peer hidden"
                                   {{ old('mood') === $value ? 'checked' : '' }}>
                            <div class="flex flex-col items-center py-3 rounded-xl border-2 border-gray-100 peer-checked:border-indigo-400 peer-checked:bg-indigo-50 hover:bg-gray-50 transition-all">
                                <span class="text-2xl mb-1">{{ $emoji }}</span>
                                <span class="text-xs text-gray-600">{{ $label }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('mood')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- 메모 -->
            <div>
                <label for="note" class="block text-sm font-medium text-gray-700 mb-1">메모</label>
                <textarea id="note" name="note" rows="4" maxlength="500"
                          placeholder="오늘 하루는 어땠나요?"
                          class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400 focus:border-transparent resize-none">{{ old('note') }}</textarea>
                @error('note')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- 버튼 -->
            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="bg-gradient-to-r from-sky-500 to-indigo-500 text-white px-6 py-2.5 rounded-xl text-sm font-medium shadow-md hover:shadow-lg hover:from-sky-600 hover:to-indigo-600 transition-all">
                    저장
                </button>
                <a href="/"
                   class="text-gray-500 border border-gray-200 px-6 py-2.5 rounded-xl text-sm hover:bg-gray-50 transition-colors">
                    취소
                </a>
            </div>
        </form>
    </div>
@endsection
