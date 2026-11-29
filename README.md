# CBoard (CMAKE v1 - AI PHP Board System) 🚀

[![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=flat&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3.3-7952B3?style=flat&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![License](https://img.shields.io/badge/License-Open_Source-success)](LICENSE)
[![Security](https://img.shields.io/badge/Security-OWASP_Compliant-success)](SECURITY.md)

[English](#english) · [한국어](#한국어)

---

## English

### Overview
**CBoard (CMAKE v1)** is a modern, open-source PHP board & CMS system built with a clean MVC architecture and integrated AI capabilities. Designed for high performance, robust security, and seamless extensibility, it empowers individuals and enterprises to launch production-ready community forums and websites with ease. *(Note: Bundled plugins carry specific distribution terms).*

---

### 📢 Notice: Open Source Community Edition
This project is released under the name **CBoard (CMAKE v1)**. Anyone (individuals and businesses alike) is free to download, modify, and deploy this core system.

> ⚠️ **Notice on Plugin Redistribution**
> - The **Core system** is distributed under the permissive **MIT License**.
> - However, the bundled plugins located in the `plugins/` directory (e.g., standalone AI chatbots) are prohibited from unauthorized redistribution, standalone resale, or unbundled repackaging. Please review each plugin's license terms prior to commercial redistribution.

---

### ✨ Key Features

#### 🎨 User Experience & Design
- ✅ **One-Click Web Installer**: Effortless installation wizard accessible directly from your browser (`/install`).
- ✅ **Premium Glassmorphism UI**: Modern dark-mode-first aesthetic with fluid typography.
- ✅ **Fully Responsive**: Flawlessly optimized across mobile, tablet, and desktop devices.
- ✅ **Multiple Board Skins**: Out-of-the-box support for Basic, Gallery, and Blog skins.
- ✅ **Independent CMS Page Manager**: Manage custom standalone pages with individual visibility and styling controls.

#### 🔒 Enterprise-Grade Security (Production Ready)
- ✅ **CSRF Protection**: Automated cryptographic token verification on all POST requests.
- ✅ **XSS Defense**: Strict DOMDocument whitelist sanitization and helper output escaping.
- ✅ **SQL Injection Prevention**: 100% PDO Prepared Statements across all database layers.
- ✅ **Secure File Uploads**: Rigorous file extension whitelisting and `.htaccess` execution blocking.
- ✅ **Brute-Force Rate Limiting**: Built-in login throttle protection.
- ✅ **Hardened Session Management**: Enforced `HttpOnly`, `Secure`, and `SameSite` cookie flags.
- ✅ **IP Access Control**: Real-time IP whitelisting and blacklisting.
- 📊 **OWASP Top 10 Compliance**: Comprehensive defense covering major attack vectors.

#### 🔧 Comprehensive Admin Capabilities
- ✅ **Global Site Settings**: Logo, themes, registration workflows, and SEO metadata.
- ✅ **Member Management**: Role-based access control (RBAC), CRUD, and manual point adjustments.
- ✅ **Board Management**: Custom skins, granular permission matrix, and pagination rules.
- ✅ **Visual Analytics**: Interactive traffic and engagement statistics powered by Chart.js.
- ✅ **Template Builder**: Easily scaffold custom skins and UI themes with a single click.

---

### 🧩 Plugin System

CBoard features a modular plugin architecture located in the `plugins/` directory:

- 🤖 **Chatbot Plugin (`plugins/chatbot/`)**: Standalone AI assistant capable of digesting your board's content and FAQs to provide intelligent automated answers.
- 🧠 **AI Manager Plugin (`plugins/ai-manager/`)**: Powers AI-assisted writing, content summarization, and moderation directly inside the admin panel.

---

### 🛠️ Tech Stack

| Category | Technology |
|---|---|
| **Backend** | PHP 8.1+ (PDO, MVC Pattern) |
| **Database** | MySQL 8.0+ / MariaDB (utf8mb4 charset) |
| **Frontend** | Bootstrap 5.3.3, jQuery 4.0, Font Awesome 6.0, Chart.js |
| **Routing** | FastRoute (`nikic/fast-route`) |
| **Rich Editor** | Asamiya Editor (Built-in rich editor) |
| **Security** | CSRF Tokens, Bcrypt Hashing, PDO, CSP, 2FA-TOTP, CAPTCHA |

---

### 🚀 Quick Start Guide

#### 1️⃣ Prerequisites
- PHP 8.1 or higher (Required extensions: `mbstring`, `gd`, `pdo_mysql`, `dom`, `openssl`)
- MySQL 8.0 or higher (If using MySQL 5.7, enable `innodb_large_prefix=ON` with `DYNAMIC` row format)
- Composer 2.x
- Web server: Apache (with `mod_rewrite` enabled) or Nginx
- Recommended: Set DocumentRoot to `public/` for maximum directory security

#### 2️⃣ Installation

```bash
# Clone the repository
git clone https://github.com/1clickmake/CBoard.git
cd CBoard

# Install dependencies
composer install

# Security dependency audit (Recommended)
composer audit
```

> You do **not** need to manually create a `.env` file. The web installer will generate it automatically upon completion.

#### 3️⃣ Web Setup Wizard
1. Open your browser and navigate to your domain (e.g., `http://localhost/install`).
2. Input your MySQL database credentials and configure your master administrator account.
3. Upon setup completion, an `install.lock` file is created to safeguard against unauthorized re-installation.

#### 4️⃣ Post-Installation Security Checklist
- Remove or restrict the `views/install/` directory.
- Verify `.env` file permissions are set to `600`.
- Enforce HTTPS across your entire domain.
- Enable Two-Factor Authentication (2FA) in your Admin Profile.

---

## 한국어

### 한 줄 소개
**CBoard (CMAKE v1)**은 누구나 다운로드하여 자유롭게 사용할 수 있는 오픈소스 PHP 게시판 & CMS 시스템입니다. 현대적인 MVC 아키텍처와 AI 통합 기능을 갖추고 있으며, 강력한 보안과 뛰어난 확장성을 제공합니다. (단, 번들된 플러그인의 개별 배포는 제한됩니다.)

---

### 📢 공지: 누구나 사용 가능한 오픈소스
이 프로젝트는 **CBoard (CMAKE v1)**이라는 이름으로 공개되었으며, 개인이나 기업 누구나 무료로 다운로드하여 수정 및 사용이 가능합니다.

> ⚠️ **주의: 플러그인 배포 제한**
> - 본체(Core) 시스템은 **MIT 라이선스**로 자유롭게 이용 가능하나, 기본 포함된 **플러그인(`plugins/` 디렉토리 내 항목)의 무단 전재, 유료 판매 및 별도 배포는 금지**되어 있습니다. 사용 시 이 점 유의해 주시기 바랍니다.

---

### ✨ 주요 특징

#### 🎨 사용자 경험
- ✅ **자동 설치 시스템**: 웹 UI를 통한 원클릭 설치 마법사 (`/install`)
- ✅ **프리미엄 Glassmorphism UI**: 다크 모드 기반 현대적 디자인
- ✅ **반응형 디자인**: 모바일/태블릿/데스크톱 완벽 대응
- ✅ **다중 게시판 스킨**: Basic, Gallery, Blog 스킨 기본 지원
- ✅ **독립 페이지 관리**: 제목 표시 조절 및 카드 스타일 적용 옵션 제공

#### 🔒 엔터프라이즈 보안 (PRODUCTION READY)
- ✅ **CSRF 보호**: 모든 POST 폼에 암호화 토큰 검증 적용
- ✅ **XSS 방지**: DOMDocument 화이트리스트 새니타이저 및 안전한 헬퍼 출력
- ✅ **SQL Injection 방지**: 100% PDO Prepared Statement 사용
- ✅ **파일 업로드 보안**: 엄격한 확장자 검증 및 `.htaccess` 스크립트 실행 원천 차단
- ✅ **Rate Limiting**: 로그인 브루트 포스 무차별 대입 공격 차단
- ✅ **세션 보안**: `HttpOnly`, `Secure`, `SameSite` 플래그 강제
- ✅ **IP 접근 제어**: 화이트리스트 및 블랙리스트 실시간 차단
- 📊 **OWASP Top 10 대응**: 주요 웹 보안 취약점 선제적 방어

#### 🔧 관리 기능
- ✅ **사이트 설정**: 로고, 템플릿, 회원가입 설정, SEO 메타데이터
- ✅ **회원 관리**: CRUD, 권한 등급, 포인트 수동 조정
- ✅ **게시판 관리**: 스킨 선택, 읽기/쓰기 권한 매트릭스, 페이징 커스터마이징
- ✅ **페이지 관리**: 가시성 및 스타일 개별 설정 가능
- ✅ **접속자 통계**: Chart.js 기반 시각화 대시보드
- ✅ **IP 접근 제어**: 실시간 차단/허용
- ✅ **템플릿 빌더**: 클릭 한 번으로 새 템플릿 생성

---

### 🧩 플러그인 시스템

이 프로젝트는 강력한 플러그인 아키텍처를 지원합니다. 플러그인은 `plugins/` 디렉토리에 위치하며, 독립적으로 동작할 수 있습니다.

- 🤖 **Chatbot Plugin (`plugins/chatbot/`)**: 사이트의 콘텐츠(게시글, 페이지, FAQ)를 학습하여 사용자 질문에 자동으로 답변하는 AI 챗봇입니다.
- 🧠 **AI Manager Plugin (`plugins/ai-manager/`)**: 관리자 페이지에서의 AI 글쓰기 보조 및 콘텐츠 요약 기능을 제공합니다.

---

### 🛠️ 기술 스택

| Category | Technology |
|---|---|
| **Backend** | PHP 8.1+ (PDO, MVC Pattern) |
| **Database** | MySQL 8.0+ / MariaDB (PDO, utf8mb4) |
| **Frontend** | Bootstrap 5.3.3, jQuery 4.0, Font Awesome 6.0, Chart.js |
| **Routing** | FastRoute (`nikic/fast-route`) |
| **Template** | Asamiya Editor (자체 탑재 위지윅 리치 에디터) |
| **Security** | CSRF Tokens, Bcrypt, PDO, CSP, 2FA-TOTP, CAPTCHA |

---

### 🚀 빠른 시작

#### 1️⃣ 시스템 요구사항
- PHP 8.1 이상 (+ `mbstring`, `gd`, `pdo_mysql`, `dom`, `openssl` 확장)
- MySQL 8.0 이상 (5.7 사용 시 `innodb_large_prefix=ON` + `DYNAMIC` row format 필요)
- Composer 2.x
- Apache (`mod_rewrite` 필요) 또는 Nginx
- 권장: DocumentRoot를 `public/`으로 지정 (보안상 가장 안전)

#### 2️⃣ 설치

```bash
# 저장소 클론
git clone https://github.com/1clickmake/CBoard.git
cd CBoard

# Composer 의존성 설치
composer install

# 의존성 보안 점검 (권장)
composer audit
```

> `.env`를 수동으로 만들 필요 없습니다. 브라우저로 접속하면 설치 마법사가 `.env`를 자동 생성합니다.

#### 3️⃣ 웹 자동 설치
1. 브라우저에서 사이트에 접속하면 `/install` 화면이 나타납니다.
2. DB 접속 정보와 관리자 계정(이메일·8자 이상 비밀번호)을 입력합니다.
3. 완료 후 `install.lock`이 생성되어 재설치가 차단됩니다.

#### 4️⃣ 설치 후 필수 조치 (보안)
- `views/install/` 디렉토리 삭제 (설치 파일 노출 방지)
- `.env` 파일 권한 `600` 확인
- HTTPS 적용 (세션 Secure 쿠키가 HTTPS에서만 동작)
- 관리자 계정 2FA 활성화 (마이페이지 → Two-Factor Authentication)
- `SECURITY.md`의 배포 체크리스트 확인

---

### 📂 프로젝트 구조

```text
CBoard/
├── app/
│   ├── Controllers/      # MVC 컨트롤러
│   ├── Core/             # 핵심 클래스 (Database, CSRF)
│   └── Services/         # 비즈니스 로직
├── config/
│   └── config.php        # 전역 설정
├── lib/
│   └── common.lib.php    # 공통 함수 라이브러리
├── plugins/              # 확장 플러그인 (Chatbot, AI Manager)
├── public/               # 웹 루트 (index.php, css, js 등)
├── views/                # 화면 템플릿
├── .env.example          # 환경 변수 템플릿
├── composer.json
├── LICENSE               # 라이선스 파일
├── SECURITY.md           # 보안 가이드
└── views/install/setup.sql # DB 스키마
```

---

## 📊 프로젝트 현황

- **버전**: CBoard (CMAKE v1.0 / v2.0)
- **개발 상태**: Production Ready ✅
- **라이선스**: Core MIT + 플러그인 별도 라이선스 (`LICENSE`, `plugins/*/LICENSE` 참조)

---

<div align="center">

**⭐ 이 프로젝트가 마음에 드셨다면 Star를 눌러주세요! ⭐**

Made with ❤️ by [@1clickmake](https://github.com/1clickmake)

</div>
