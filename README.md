# Weather Mood Journal - 오늘의 날씨 기분 일기장

날씨와 기분을 함께 기록하는 일기장 웹 애플리케이션입니다.

## 기술 스택

- PHP 8.x / Laravel 12.x
- SQLite
- Tailwind CSS (CDN)

## 설치 및 실행

```bash
# 프로젝트 클론
git clone https://github.com/kagla/weather-mood-journal.git
cd weather-mood-journal

# 의존성 설치
composer install
npm install

# 환경 설정
cp .env.example .env
php artisan key:generate

# 데이터베이스 생성 및 마이그레이션
touch database/database.sqlite
php artisan migrate

# 개발 서버 실행
php artisan serve
```

브라우저에서 `http://127.0.0.1:8000` 으로 접속합니다.

## 사용 방법

### 일기 목록 보기

- 메인 페이지(`/`)에서 작성한 일기를 최신순으로 확인할 수 있습니다.
- 각 카드에 날짜, 날씨 아이콘, 기분 이모지, 메모가 표시됩니다.

### 일기 작성

1. "새 일기 쓰기" 버튼을 클릭합니다.
2. 날짜를 선택합니다 (기본값: 오늘).
3. 날씨를 선택합니다: ☀️ 맑음 / ☁️ 흐림 / 🌧️ 비 / ❄️ 눈
4. 기분을 선택합니다: 😁 최고 / 🙂 좋음 / 😐 보통 / 😔 슬픔 / 😢 최악
5. 메모를 입력합니다 (선택사항, 최대 500자).
6. "저장" 버튼을 클릭합니다.

### 일기 삭제

- 일기 카드 하단의 "삭제" 버튼을 클릭합니다.
- 확인 대화상자에서 "확인"을 누르면 삭제됩니다.
